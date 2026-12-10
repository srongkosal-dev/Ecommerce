<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $products = $request->user()->wishlist()->active()->withRating()->with(['category', 'brand'])
            ->orderByPivot('created_at', 'desc')->get();

        return view('wishlist.index', [
            'products' => $products,
            'wishlistIds' => $products->pluck('id')->all(),
        ]);
    }

    public function toggle(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $result = $request->user()->wishlist()->toggle($product->id);
        $saved = ! empty($result['attached']);
        $message = $saved ? "{$product->name} saved to your wishlist." : "{$product->name} removed from your wishlist.";

        if ($request->expectsJson()) {
            return response()->json(['saved' => $saved, 'message' => $message]);
        }

        return back()->with('success', $message);
    }
}
