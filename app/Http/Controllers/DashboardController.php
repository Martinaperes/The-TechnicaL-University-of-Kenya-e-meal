<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        // counts
        $pendingOrders   = Order::where('status', 'pending')->count();
        $paidOrders      = Order::where('status', 'paid')->count();
        $completedOrders = Order::where('status', 'completed')->count();

        // revenue (your orders table uses `total`)
        $revenue = Order::sum('total');

        // last 7 days transaction totals
        $transactionHistory = Order::selectRaw('SUM(total) as total, DATE(created_at) as date')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->take(7)
            ->get();

        return view('admin.dashboard', compact(
            'pendingOrders',
            'paidOrders',
            'completedOrders',
            'revenue',
            'transactionHistory'
        ));
    }
}
