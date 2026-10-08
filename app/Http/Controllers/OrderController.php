<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Pesanan aktif (belum selesai/ditolak). */
    public function index(): View
    {
        $orders = auth()->user()->orders()
            ->withCount('items')
            ->whereNotIn('status', [Order::STATUS_SELESAI, Order::STATUS_DITOLAK])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /** Riwayat pesanan selesai/ditolak. */
    public function history(): View
    {
        $orders = auth()->user()->orders()
            ->withCount('items')
            ->whereIn('status', [Order::STATUS_SELESAI, Order::STATUS_DITOLAK])
            ->latest()
            ->paginate(10);

        return view('orders.history', compact('orders'));
    }

    public function show(Order $order): View
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items', 'courier');

        return view('orders.show', compact('order'));
    }
}
