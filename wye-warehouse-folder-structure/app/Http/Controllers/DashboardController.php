<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatus;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $statuses = OrderStatus::orderBy('sort_order')->get();

        $counts = [
            'active_orders' => Order::whereHas('status', fn ($q) => $q->whereIn('slug', ['new', 'picking', 'packing', 'ready-to-dispatch']))->count(),
            'picking_orders' => Order::whereHas('status', fn ($q) => $q->where('slug', 'picking'))->count(),
            'packing_orders' => Order::whereHas('status', fn ($q) => $q->where('slug', 'packing'))->count(),
            'ready_to_dispatch' => Order::whereHas('status', fn ($q) => $q->where('slug', 'ready-to-dispatch'))->count(),
            'completed_today' => Order::whereDate('completed_at', today())->count(),
            'paused_orders' => Order::whereHas('status', fn ($q) => $q->whereIn('slug', ['paused-picking', 'paused-packing']))->count(),
            'cancelled_orders' => Order::whereHas('status', fn ($q) => $q->where('slug', 'cancelled'))->count(),
            'dispatch_value_today' => Order::whereDate('completed_at', today())->sum('order_value'),
        ];

        $statusSummary = $statuses->map(function ($status) {
            return [
                'name' => $status->name,
                'slug' => $status->slug,
                'count' => Order::where('order_status_id', $status->id)->count(),
            ];
        });

        $recentOrders = Order::with(['unit', 'manager', 'assignedTo', 'status'])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard', compact('counts', 'statusSummary', 'recentOrders'));
    }
}
