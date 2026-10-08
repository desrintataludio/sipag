<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::with(['customer', 'courier'])
            ->withCount('items')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    /** Halaman Pembayaran: transfer menunggu verifikasi. */
    public function payments(): View
    {
        $orders = Order::with(['customer'])
            ->withCount('items')
            ->where('payment_method', Order::PAYMENT_TRANSFER)
            ->where('payment_status', Order::PAYMENT_UNPAID)
            ->where('status', '!=', Order::STATUS_DITOLAK)
            ->latest()
            ->paginate(15);

        return view('admin.payments.index', compact('orders'));
    }

    /** Halaman Pengiriman: siap diantar & dalam perjalanan. */
    public function delivery(): View
    {
        $orders = Order::with(['customer', 'courier'])
            ->withCount('items')
            ->whereIn('status', [Order::STATUS_SIAP_DIANTAR, Order::STATUS_DALAM_PERJALANAN])
            ->latest()
            ->paginate(15);

        $couriers = User::where('role', User::ROLE_KURIR)->get();

        return view('admin.delivery.index', compact('orders', 'couriers'));
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'customer', 'courier']);

        $couriers = User::where('role', User::ROLE_KURIR)->get();

        return view('admin.orders.show', compact('order', 'couriers'));
    }

    public function approve(Order $order): RedirectResponse
    {
        if ($order->status !== Order::STATUS_MENUNGGU) {
            return back()->with('error', 'Hanya pesanan menunggu persetujuan yang bisa disetujui.');
        }

        $order->update(['status' => Order::STATUS_DISETUJUI]);

        Notifier::toUser($order->customer, 'Pesanan Disetujui', 'Pesanan '.$order->code.' telah disetujui dan akan segera diproses.', route('orders.show', $order));

        return back()->with('success', 'Pesanan '.$order->code.' disetujui.');
    }

    public function reject(Order $order): RedirectResponse
    {
        if ($order->status !== Order::STATUS_MENUNGGU) {
            return back()->with('error', 'Hanya pesanan menunggu persetujuan yang bisa ditolak.');
        }

        $this->restoreStock($order);
        $order->update(['status' => Order::STATUS_DITOLAK]);

        Notifier::toUser($order->customer, 'Pesanan Ditolak', 'Maaf, pesanan '.$order->code.' ditolak oleh penjual.', route('orders.show', $order));

        return back()->with('success', 'Pesanan '.$order->code.' ditolak.');
    }

    public function process(Order $order): RedirectResponse
    {
        if ($order->status !== Order::STATUS_DISETUJUI) {
            return back()->with('error', 'Urutan status tidak valid.');
        }

        $order->update(['status' => Order::STATUS_DIPROSES]);

        Notifier::toUser($order->customer, 'Pesanan Diproses', 'Pesanan '.$order->code.' sedang diproses.', route('orders.show', $order));

        return back()->with('success', 'Pesanan '.$order->code.' ditandai diproses.');
    }

    public function ready(Order $order): RedirectResponse
    {
        if ($order->status !== Order::STATUS_DIPROSES) {
            return back()->with('error', 'Urutan status tidak valid.');
        }

        $order->update(['status' => Order::STATUS_SIAP_DIANTAR]);

        Notifier::toUser($order->customer, 'Pesanan Siap Diantar', 'Pesanan '.$order->code.' siap diantar. Menunggu penugasan kurir.', route('orders.show', $order));

        return back()->with('success', 'Pesanan '.$order->code.' siap diantar. Silakan tugaskan kurir.');
    }

    public function assignCourier(Request $request, Order $order): RedirectResponse
    {
        if ($order->status !== Order::STATUS_SIAP_DIANTAR) {
            return back()->with('error', 'Pesanan harus berstatus siap diantar sebelum ditugaskan ke kurir.');
        }

        $validated = $request->validate([
            'courier_id' => ['required', 'exists:users,id'],
        ]);

        $courier = User::where('role', User::ROLE_KURIR)->findOrFail($validated['courier_id']);

        $order->update(['courier_id' => $courier->id, 'accepted_at' => null]);

        Notifier::toUser($courier, 'Tugas Pengantaran Baru', 'Tugas antar '.$order->code.' untuk '.$order->customer?->name.' ('.$order->items_count.' item).', route('kurir.tasks.show', $order));

        return back()->with('success', 'Tugas pengantaran '.$order->code.' dikirim ke '.$courier->name.'.');
    }

    public function verifyPayment(Order $order): RedirectResponse
    {
        if ($order->payment_method !== Order::PAYMENT_TRANSFER) {
            return back()->with('error', 'Pesanan ini metode pembayarannya COD.');
        }

        if ($order->payment_status === Order::PAYMENT_PAID) {
            return back()->with('error', 'Pembayaran sudah lunas.');
        }

        $order->update(['payment_status' => Order::PAYMENT_PAID]);

        Notifier::toUser($order->customer, 'Pembayaran Diverifikasi', 'Pembayaran transfer pesanan '.$order->code.' telah diverifikasi dan lunas.', route('orders.show', $order));

        return back()->with('success', 'Pembayaran pesanan '.$order->code.' ditandai lunas.');
    }

    private function restoreStock(Order $order): void
    {
        foreach ($order->items as $item) {
            $item->product?->increment('stock', $item->qty);
        }
    }
}
