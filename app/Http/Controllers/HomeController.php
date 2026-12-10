<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\Team;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $base = fn () => Product::active()->withRating()->with(['category', 'brand']);

        return view('home', [
            'categories' => Category::orderBy('sort_order')->get(),
            'bestSellers' => $base()->where('is_featured', true)->orderByDesc('sold_count')->take(8)->get(),
            'newArrivals' => $base()->where('is_new', true)->latest()->take(6)->get(),
            'nationalTeams' => Team::where('type', 'national')->orderBy('sort_order')->get(),
            'clubTeams' => Team::where('type', 'club')->orderBy('sort_order')->get(),
            'testimonial' => Review::where('is_approved', true)->where('rating', 5)->with('product')->latest()->first(),
            'wishlistIds' => auth()->user()?->wishlist()->pluck('products.id')->all() ?? [],
        ]);
    }
}
