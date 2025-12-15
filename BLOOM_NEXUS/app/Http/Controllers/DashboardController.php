<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function admin()
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'recent_orders' => Order::with(['user', 'items'])
                ->latest()
                ->take(5)
                ->get(),
            'low_stock_products' => Product::where('stock_quantity', '<', 10)
                ->orderBy('stock_quantity')
                ->take(5)
                ->get(),
        ];

        return view('dashboards.admin', compact('stats'));
    }

    /**
     * Show the customer dashboard.
     */
    public function customer()
    {
        $user = Auth::user();
        
        $data = [
            'activeTab' => 'overview',
            'user' => $user,
            'recentOrders' => $user->recentOrders(3),
            'wishlistCount' => 0, // Add wishlist functionality if needed
            'cartCount' => $user->cart_count,
            'recommendedProducts' => Product::active()
                ->inStock()
                ->featured()
                ->take(4)
                ->get(),
            'orderStats' => [
                'total' => $user->orders()->count(),
                'pending' => $user->orders()->where('status', 'pending')->count(),
                'processing' => $user->orders()->where('status', 'processing')->count(),
                'completed' => $user->orders()->where('status', 'completed')->count(),
            ]
        ];

        return view('dashboards.customer', $data);
    }

    /**
     * Show the supplier dashboard.
     */
    public function supplier()
    {
        $user = Auth::user();
        
        // Get products managed by this supplier
        $products = $user->products()
            ->with(['category'])
            ->latest()
            ->take(5)
            ->get();
            
        $stats = [
            'total_products' => $user->products()->count(),
            'low_stock_products' => $user->products()
                ->where('stock_quantity', '<', 10)
                ->count(),
            'out_of_stock_products' => $user->products()
                ->where('stock_quantity', '<=', 0)
                ->count(),
            'recent_orders' => Order::whereHas('items.product', function($query) use ($user) {
                    $query->where('supplier_id', $user->id);
                })
                ->with(['items.product'])
                ->latest()
                ->take(5)
                ->get(),
        ];

        return view('dashboards.supplier', compact('stats', 'products'));
    }
}
