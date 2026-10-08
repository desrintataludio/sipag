<?php

namespace App\Http\Controllers\Courier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Tugas aktif kurir. */
    public function index(): View
    {
        $orders = Order::with('customer')
            ->withCount('items')
            ->where('courier_id', auth()->id())
            ->whereIn('status', [Order::STATUS_SIAP_DIANTAR, Order::STATUS_DALAM_PERJALANAN])
            ->latest()
            ->paginate(10);

        return view('courier.orders.index', compact('orders'));
    }

    /** Riwayat tugas selesai. */
    public function history(): View
    {
        $orders = Order::with('customer')
            ->withCount('items')
            ->where('courier_id', auth()->id())
            ->where('status', Order::STATUS_SELESAI)
            ->latest()
            ->paginate(10);

        return view('courier.orders.history', compact('orders'));
    }

    public function show(Order $order): View
    {
        $this->authorizeCourier($order);

        $order->load('items', 'customer');

        return view('courier.orders.show', compact('order'));
    }

    /** Kurir menerima tugas. */
    public function accept(Order $order): RedirectResponse
    {
        $this->authorizeCourier($order);

        if ($order->status !== Order::STATUS_SIAP_DIANTAR || $order->accepted_at) {
            return back()->with('error', 'Tugas tidak bisa diterima.');
        }

        $order->update(['accepted_at' => now()]);

        return back()->with('success', 'Tugas '.$order->code.' diterima. Silakan antar pesanan.');
    }

    /** Mulai antar -> dalam perjalanan. */
    public function inTransit(Order $order): RedirectResponse
    {
        $this->authorizeCourier($order);

        if ($order->status !== Order::STATUS_SIAP_DIANTAR || ! $order->accepted_at) {
            return back()->with('error', 'Terima tugas dulu sebelum berangkat.');
        }

        $order->update(['status' => Order::STATUS_DALAM_PERJALANAN]);

        Notifier::toUser($order->customer, 'Pesanan Dalam Perjalanan', 'Pesanan '.$order->code.' sedang dalam perjalanan ke alamat Anda.', route('orders.show', $order));

        return back()->with('success', 'Pesanan '.$order->code.' dalam perjalanan.');
    }

    /** Konfirmasi sampai -> selesai. */
    public function complete(Order $order): RedirectResponse
    {
        $this->authorizeCourier($order);

        if ($order->status !== Order::STATUS_DALAM_PERJALANAN) {
            return back()->with('error', 'Pesanan harus dalam perjalanan dulu.');
        }

        if ($order->payment_method === Order::PAYMENT_COD) {
            $order->update(['payment_status' => Order::PAYMENT_PAID]);
        }

        $order->update(['status' => Order::STATUS_SELESAI]);

        Notifier::toUser($order->customer, 'Pesanan Selesai', 'Pesanan '.$order->code.' telah diterima. Terima kasih!', route('orders.show', $order));

        return back()->with('success', 'Pesanan '.$order->code.' selesai dikirim.');
    }

    private function authorizeCourier(Order $order): void
    {
        if ($order->courier_id !== auth()->id()) {
            abort(403);
        }
    }
}
