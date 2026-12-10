<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with(['category', 'brand'])
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', '%'.$request->q.'%')->orWhere('sku', 'like', '%'.$request->q.'%')))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->when($request->stock === 'low', fn ($q) => $q->where('stock', '<=', 5))
            ->when($request->stock === 'out', fn ($q) => $q->where('stock', 0))
            ->latest()->paginate(15)->withQueryString();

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
        $product = Product::create($this->validated($request));

        return redirect()->route('admin.products.index')->with('success', "Product “{$product->name}” created.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', $this->formData($product));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validated($request, $product));

        return redirect()->route('admin.products.index')->with('success', "Product “{$product->name}” updated.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteUpload($product->image);
        $product->delete();

        return back()->with('success', 'Product deleted.');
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
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'sizes' => ['nullable', 'string', 'max:200'],
            'image_upload' => ['nullable', 'image', 'max:4096'],
            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
            'is_new' => ['boolean'],
        ]);

        $data['slug'] = ($data['slug'] ?? null) ?: $this->uniqueSlug($data['name'], $product?->id);
        $data['sizes'] = collect(explode(',', $data['sizes'] ?? ''))->map(fn ($s) => trim($s))->filter()->unique()->values()->all() ?: null;
        foreach (['is_active', 'is_featured', 'is_new'] as $flag) {
            $data[$flag] = $request->boolean($flag);
        }

        if ($request->hasFile('image_upload')) {
            $this->deleteUpload($product?->image);
            $data['image'] = 'storage/'.$request->file('image_upload')->store('products', 'public');
        }
        unset($data['image_upload']);

        return $data;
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
