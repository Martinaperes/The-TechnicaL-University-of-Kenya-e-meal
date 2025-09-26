<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
{
    // Total Orders
    $totalOrders = Order::count();

    // Total Revenue (based on amount_paid)
    $totalRevenue = Order::where('status', 'completed')->sum('amount_paid');

    // Average Order Value
    $avgOrderValue = Order::where('status', 'completed')->avg('amount_paid');

    // Monthly Revenue
    $monthlyRevenue = Order::selectRaw('MONTH(created_at) as month, SUM(amount_paid) as revenue')
        ->where('status', 'completed')
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('revenue', 'month');

    //  Top Meals
    $topMeals = \DB::table('order_items')
        ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
        ->select('menu_items.name as meal_name', \DB::raw('COUNT(*) as count'))
        ->groupBy('menu_items.name')
        ->orderByDesc('count')
        ->limit(5)
        ->get();

    return view('admin.reports.index', compact(
        'totalOrders',
        'totalRevenue',
        'avgOrderValue',
        'monthlyRevenue',
        'topMeals'
    ));
}

}
