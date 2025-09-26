<?php
use App\Models\Order;

class ReportsController extends Controller
{
    public function index()
    {
        // Income per day
        $dailyIncome = Order::selectRaw('DATE(created_at) as date, SUM(total) as income')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        return view('admin.reports.index', compact('dailyIncome'));
    }
}
