<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $orders = ServiceOrder::query()
            ->when(
                ! $request->user()->isAdmin(),
                fn ($query) => $query->where('technician_id', $request->user()->id)
            );

        $counts = (clone $orders)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $statuses = array_replace(
            array_fill_keys(ServiceOrder::STATUSES, 0),
            $counts->all()
        );

        $recentOrders = (clone $orders)
            ->with(['client', 'equipment', 'technician'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact('recentOrders', 'statuses'));
    }
}
