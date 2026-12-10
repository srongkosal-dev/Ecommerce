<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $valid = fn () => Order::where('status', '!=', 'cancelled');
        $from = Carbon::today()->subDays(13);

        $daily = $valid()->where('created_at', '>=', $from)->get(['total', 'created_at'])
            ->groupBy(fn ($o) => $o->created_at->format('Y-m-d'))
            ->map->sum('total');
        $chart = collect(range(0, 13))->map(function ($i) use ($from, $daily) {
            $day = $from->copy()->addDays($i);

            return ['label' => $day->format('M j'), 'value' => round((float) ($daily[$day->format('Y-m-d')] ?? 0), 2)];
        });

        return view('admin.dashboard', [
            'stats' => [
                'revenue' => (float) $valid()->sum('total'),
                'revenue_30' => (float) $valid()->where('created_at', '>=', now()->subDays(30))->sum('total'),
                'orders' => Order::count(),
                'pending' => Order::where('status', 'pending')->count(),
                'customers' => User::where('is_admin', false)->count(),
                'products' => Product::count(),
                'low_stock' => Product::where('stock', '<=', 5)->count(),
                'messages' => ContactMessage::where('is_read', false)->count(),
            ],
            'chart' => $chart,
            'recentOrders' => Order::latest()->take(8)->get(),
            'lowStock' => Product::where('stock', '<=', 5)->orderBy('stock')->take(6)->get(),
            'topProducts' => OrderItem::selectRaw('product_name, sum(quantity) as qty, sum(line_total) as revenue')
                ->whereHas('order', fn ($q) => $q->where('status', '!=', 'cancelled'))
                ->groupBy('product_name')->orderByDesc('qty')->take(5)->get(),
        ]);
    }
}
