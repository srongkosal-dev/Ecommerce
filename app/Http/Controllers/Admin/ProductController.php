<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with(['category', 'brand', 'images', 'variants'])
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', '%'.$request->q.'%')->orWhere('sku', 'like', '%'.$request->q.'%')))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->when($request->stock === 'low', fn ($q) => $q->where('stock', '<=', (int) setting('low_stock_threshold')))
            ->when($request->stock === 'out', fn ($q) => $q->where('stock', 0))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', $this->formData(new Product(['is_active' => true, 'stock' => 10])));
    }

    public function store(Request $request): RedirectResponse
    {
        $product = DB::transaction(function () use ($request) {
            [$data, $variants] = $this->validated($request);
            $product = Product::create($data);
            $this->saveVariants($product, $variants);
            $this->saveImages($request, $product);

            return $product;
        });

        return redirect()->route('admin.products.edit', $product)->with('success', "Product “{$product->name}” created.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', $this->formData($product->load(['images', 'variants'])));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        DB::transaction(function () use ($request, $product) {
            [$data, $variants] = $this->validated($request, $product);
            $product->update($data);
            $this->saveVariants($product, $variants);
            $this->saveImages($request, $product);
        });

        return redirect()->route('admin.products.edit', $product)->with('success', "Product “{$product->name}” saved.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        foreach ($product->images as $image) {
            $this->deleteUpload($image->path);
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'categories' => Category::orderBy('sort_order')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'teams' => Team::orderBy('type')->orderBy('name')->get(),
        ];
    }

    /** @return array{0: array, 1: array<int, array{size:string, stock:int}>} */
    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', 'alpha_dash', Rule::unique('products')->ignore($product?->id)],
            'sku' => ['required', 'string', 'max:60', Rule::unique('products')->ignore($product?->id)],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'team_id' => ['nullable', 'exists:teams,id'],
            'kicker' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999'],
            'compare_at_price' => ['nullable', 'numeric', 'gt:price', 'max:99999'],
            'stock' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'variants' => ['nullable', 'array', 'max:40'],
            'variants.*.size' => ['nullable', 'string', 'max:20'],
            'variants.*.stock' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['image', 'max:4096'],
            'remove_images' => ['nullable', 'array'],
            'image_order' => ['nullable', 'array'],
            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
            'is_new' => ['boolean'],
        ], [
            'images.*.image' => 'Each photo must be an image file.',
            'images.*.max' => 'Each photo must be 4 MB or smaller.',
        ]);

        $variants = collect($data['variants'] ?? [])
            ->filter(fn ($v) => trim((string) ($v['size'] ?? '')) !== '')
            ->map(fn ($v) => ['size' => trim($v['size']), 'stock' => (int) ($v['stock'] ?? 0)])
            ->unique('size')->values()->all();

        $data['slug'] = ($data['slug'] ?? null) ?: $this->uniqueSlug($data['name'], $product?->id);
        $data['stock'] = $variants ? array_sum(array_column($variants, 'stock')) : (int) ($data['stock'] ?? 0);
        foreach (['is_active', 'is_featured', 'is_new'] as $flag) {
            $data[$flag] = $request->boolean($flag);
        }
        unset($data['variants'], $data['images'], $data['remove_images'], $data['image_order']);

        return [$data, $variants];
    }

    private function saveVariants(Product $product, array $variants): void
    {
        $keep = [];
        foreach ($variants as $i => $v) {
            $keep[] = $product->variants()->updateOrCreate(['size' => $v['size']], ['stock' => $v['stock'], 'sort_order' => $i])->id;
        }
        // Sizes removed from the form are deleted; past orders keep their size text.
        $product->variants()->whereNotIn('id', $keep)->delete();
    }

    private function saveImages(Request $request, Product $product): void
    {
        foreach ($product->images()->whereIn('id', $request->input('remove_images', []))->get() as $image) {
            $this->deleteUpload($image->path);
            $image->delete();
        }
        foreach ((array) $request->input('image_order', []) as $id => $order) {
            $product->images()->whereKey($id)->update(['sort_order' => (int) $order]);
        }
        $next = (int) $product->images()->max('sort_order') + 1;
        foreach ($request->file('images', []) as $file) {
            $product->images()->create(['path' => 'storage/'.$file->store('products', 'public'), 'sort_order' => $next++]);
        }
        $product->syncCoverImage();
    }

    private function uniqueSlug(string $name, ?int $ignoreId): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $i = 2;
        while (Product::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    private function deleteUpload(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(substr($path, strlen('storage/')));
        }
    }
}
