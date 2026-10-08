<?php

namespace App\Http\Controllers\Courier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $courierId = auth()->id();

        return view('courier.dashboard', [
            'activeOrders' => Order::with('customer')
                ->withCount('items')
                ->where('courier_id', $courierId)
                ->whereIn('status', [Order::STATUS_SIAP_DIANTAR, Order::STATUS_DALAM_PERJALANAN])
                ->latest()
                ->get(),
            'waitingAccept' => Order::where('courier_id', $courierId)
                ->where('status', Order::STATUS_SIAP_DIANTAR)
                ->whereNull('accepted_at')
                ->count(),
            'inTransit' => Order::where('courier_id', $courierId)
                ->where('status', Order::STATUS_DALAM_PERJALANAN)
                ->count(),
            'doneCount' => Order::where('courier_id', $courierId)
                ->where('status', Order::STATUS_SELESAI)
                ->count(),
        ]);
    }
}
