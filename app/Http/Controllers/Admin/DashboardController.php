<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users'           => User::count(),
            'products'        => Product::count(),
            'orders'          => Order::count(),
            'pending_reviews' => Review::where('status', 'pending')->count(),
            'revenue'         => Order::where('status', 'completed')->sum('total'),
            'pending_orders'  => Order::where('status', 'pending')->count(),
        ];

        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $pendingReviews = Review::where('status', 'pending')->with('user', 'product')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'pendingReviews'));
    }
}
