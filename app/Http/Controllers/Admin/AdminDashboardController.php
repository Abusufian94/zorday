<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalSales  = Order::where('status', 'paid')->sum('total');
        $paidOrders  = Order::where('status', 'paid')->count();
        $unpaidOrders = Order::where('status', 'unpaid')->count();

        $chartData = [
            'labels' => ['Paid', 'Unpaid'],
            'values' => [$paidOrders, $unpaidOrders],
        ];

        return view('admin.dashboard', compact('totalSales', 'paidOrders', 'unpaidOrders', 'chartData'));
    }
}
