<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $productCount = Schema::hasTable('products') ? Product::count() : 0;

        $lowStockCount = (Schema::hasTable('products') && Schema::hasColumn('products', 'stock'))
            ? Product::where('stock', '<=', 5)->count()
            : 0;

        $pendingOrderCount = (Schema::hasTable('orders') && Schema::hasColumn('orders', 'status'))
            ? Order::where('status', 'pending')->count()
            : 0;

        $todaySales = 0;
        if (
            Schema::hasTable('orders')
            && Schema::hasColumn('orders', 'ordered_at')
            && Schema::hasColumn('orders', 'status')
            && Schema::hasColumn('orders', 'grand_total')
        ) {
            $todaySales = Order::whereDate('ordered_at', today())
                ->whereNotIn('status', ['cancelled'])
                ->sum('grand_total');
        }

        $latestOrders = collect();
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'ordered_at')) {
            $latestOrders = Order::with('user')
                ->latest('ordered_at')
                ->take(5)
                ->get();
        }

        return view('admin.dashboard', [
            'productCount' => $productCount,
            'lowStockCount' => $lowStockCount,
            'pendingOrderCount' => $pendingOrderCount,
            'todaySales' => $todaySales,
            'latestOrders' => $latestOrders,
        ]);
    }
}