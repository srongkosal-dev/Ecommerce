<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Request $request, Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'brand', 'team'])->loadAvg('reviews as rating_avg', 'rating')->loadCount('reviews as rating_count');
        $user = $request->user();

        $related = Product::active()->withRating()->with(['category', 'brand'])
            ->whereKeyNot($product->id)
            ->where(fn ($q) => $q->where('category_id', $product->category_id)
                ->when($product->team_id, fn ($q) => $q->orWhere('team_id', $product->team_id)))
            ->orderByDesc('sold_count')->take(4)->get();

        $distribution = $product->reviews()->reorder()->selectRaw('rating, count(*) as total')
            ->groupBy('rating')->pluck('total', 'rating');

        return view('product.show', [
            'product' => $product,
            'reviews' => $product->reviews()->paginate(5, ['*'], 'reviews')->fragment('reviews'),
            'distribution' => $distribution,
            'related' => $related,
            'inWishlist' => $user?->hasInWishlist($product) ?? false,
            'userReview' => $user ? $product->reviews()->where('user_id', $user->id)->first() : null,
            'hasPurchased' => $user ? $user->orders()->where('status', '!=', 'cancelled')
                ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))->exists() : false,
            'wishlistIds' => $user?->wishlist()->pluck('products.id')->all() ?? [],
        ]);
    }
}
