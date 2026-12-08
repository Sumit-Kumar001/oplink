<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()->orders()->with('items')->latest()->get();
        $countedOrders = $orders->where('status', '!=', 'cancelled');
        $stats = [
            'orders' => $countedOrders->count(),
            'items' => $countedOrders->sum(fn ($order) => $order->items->sum('quantity')),
            'spent' => $countedOrders->sum('total'),
        ];

        return view('dashboard', compact('orders', 'stats'));
    }
}
