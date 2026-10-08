<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CartService;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function create(): View|RedirectResponse
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.show')->with('error', 'Keranjang kosong.');
        }

        return view('checkout.create', [
            'items' => $items,
            'total' => $this->cart->total(),
            'user' => auth()->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'delivery_address' => ['required', 'string', 'max:1000'],
            'phone' => ['required', 'string', 'max:20'],
            'payment_method' => ['required', 'in:cod,transfer'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.show')->with('error', 'Keranjang kosong.');
        }

        $order = DB::transaction(function () use ($validated, $items) {
            $total = 0;

            $order = Order::create([
                'code' => 'ORD-'.now()->format('ymd').'-'.strtoupper(substr(uniqid(), -6)),
                'user_id' => auth()->id(),
                'status' => Order::STATUS_MENUNGGU,
                'payment_method' => $validated['payment_method'],
                'payment_status' => Order::PAYMENT_UNPAID,
                'total' => 0,
                'delivery_address' => $validated['delivery_address'],
                'phone' => $validated['phone'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                $product = $item['product'];
                $qty = $item['qty'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'qty' => $qty,
                ]);

                $total += $product->price * $qty;

                $product->decrement('stock', $qty);
            }

            $order->update(['total' => $total]);

            return $order;
        });

        $this->cart->clear();

        $url = route('admin.orders.show', $order);
        Notifier::toAdmins('Pesanan Baru', 'Pesanan '.$order->code.' dari '.auth()->user()->name.' menunggu persetujuan.', $url);

        if ($order->payment_method === Order::PAYMENT_TRANSFER) {
            Notifier::toAdmins('Pembayaran Baru', 'Pembayaran transfer pesanan '.$order->code.' menunggu verifikasi.', $url);
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan '.$order->code.' berhasil dibuat!');
    }
}
