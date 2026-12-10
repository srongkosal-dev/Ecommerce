<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\Team;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $base = fn () => Product::forCards();

        return view('home', [
            'categories' => Category::orderBy('sort_order')->get(),
            'banners' => Banner::active()->get(),
            'bestSellers' => $base()->where('is_featured', true)->orderByDesc('sold_count')->take(10)->get(),
            'newArrivals' => $base()->where('is_new', true)->latest()->take(8)->get(),
            'saleProducts' => $base()->whereNotNull('compare_at_price')->whereColumn('compare_at_price', '>', 'price')->orderByDesc('sold_count')->take(4)->get(),
            'nationalTeams' => Team::where('type', 'national')->orderBy('sort_order')->get(),
            'clubTeams' => Team::where('type', 'club')->orderBy('sort_order')->get(),
            'testimonials' => Review::where('is_approved', true)->where('rating', 5)->with('product')->latest()->take(3)->get(),
            'wishlistIds' => auth()->user()?->wishlist()->pluck('products.id')->all() ?? [],
        ]);
    }
}
