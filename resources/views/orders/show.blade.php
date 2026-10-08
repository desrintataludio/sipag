@extends('layouts.app')

@section('title', 'Detail Pesanan '.$order->code)

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-semibold">Pesanan {{ $order->code }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
        </div>
        <x-status-badge :status="$order->status" class="text-sm" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6">
                <h2 class="font-semibold mb-4">Item Pesanan</h2>
                <ul class="divide-y divide-gray-100">
                    @foreach ($order->items as $item)
                        <li class="flex justify-between py-3 text-sm">
                            <span>{{ $item->product_name }} × {{ $item->qty }}</span>
                            <span class="font-medium">Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="flex justify-between border-t border-gray-200 pt-4 mt-2">
                    <span class="text-gray-500 text-sm">Total</span>
                    <span class="font-bold text-lg text-sky-700">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>

            @if ($order->payment_method === \App\Models\Order::PAYMENT_TRANSFER && $order->payment_status !== \App\Models\Order::PAYMENT_PAID && ! $order->isFinished())
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6 text-sm text-amber-800">
                    <h2 class="font-semibold mb-2">Instruksi Pembayaran (Transfer)</h2>
                    <p>Transfer sebesar <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong> ke:</p>
                    <p class="mt-1">BCA <span class="font-mono">1234567890</span> a.n. <strong>SIPAG</strong></p>
                    <p class="mt-2">Status pembayaran: <strong>{{ $order->paymentStatusLabel() }}</strong> — menunggu verifikasi penjual.</p>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6">
                <h2 class="font-semibold mb-4">Status Pesanan</h2>
                <x-status-timeline :order="$order" />
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 h-fit space-y-4 text-sm">
                <div>
                    <p class="text-gray-500">Alamat Pengiriman</p>
                    <p class="mt-1">{{ $order->delivery_address }}</p>
                </div>
                <div>
                    <p class="text-gray-500">No. HP</p>
                    <p class="mt-1">{{ $order->phone }}</p>
                </div>
                @if ($order->notes)
                    <div>
                        <p class="text-gray-500">Catatan</p>
                        <p class="mt-1">{{ $order->notes }}</p>
                    </div>
                @endif
                <div>
                    <p class="text-gray-500">Pembayaran</p>
                    <p class="mt-1">{{ $order->paymentMethodLabel() }} · {{ $order->paymentStatusLabel() }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Kurir</p>
                    <p class="mt-1">{{ $order->courier?->name ?? 'Belum ditugaskan' }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
