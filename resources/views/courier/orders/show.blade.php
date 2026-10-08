@extends('layouts.app')

@section('title', 'Detail Pengantaran '.$order->code)

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-semibold">Pengantaran {{ $order->code }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
        </div>
        <x-status-badge :status="$order->status" class="text-sm" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6">
                <h2 class="font-semibold mb-4">Item yang Diambil</h2>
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

            <div class="rounded-2xl border border-gray-200 bg-white p-6">
                <h2 class="font-semibold mb-4">Aksi Pengiriman</h2>

                <div class="flex flex-wrap gap-3">
                    @if ($order->status === \App\Models\Order::STATUS_SIAP_DIANTAR && ! $order->accepted_at)
                        <form method="POST" action="{{ route('kurir.tasks.accept', $order) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-sky-700">✔ Terima Tugas</button>
                        </form>
                    @endif

                    @if ($order->status === \App\Models\Order::STATUS_SIAP_DIANTAR && $order->accepted_at)
                        <form method="POST" action="{{ route('kurir.tasks.transit', $order) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg bg-orange-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-orange-700">🚚 Mulai Diantar (Dalam Perjalanan)</button>
                        </form>
                    @endif

                    @if ($order->status === \App\Models\Order::STATUS_DALAM_PERJALANAN)
                        <form method="POST" action="{{ route('kurir.tasks.complete', $order) }}"
                              onsubmit="return confirm('Konfirmasi pesanan sudah diterima pelanggan?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg bg-green-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-green-700">✔ Konfirmasi Selesai Diterima</button>
                        </form>
                    @endif

                    @if ($order->status === \App\Models\Order::STATUS_SELESAI)
                        <p class="text-sm text-green-700 font-medium">Pengantaran selesai {{ $order->updated_at->diffForHumans() }}. ✔</p>
                    @endif
                </div>

                @if ($order->payment_method === 'cod' && $order->payment_status !== 'lunas' && $order->status === \App\Models\Order::STATUS_DALAM_PERJALANAN)
                    <p class="mt-4 rounded-lg bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800">
                        💰 Tagih <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong> (COD) kepada pelanggan saat serah terima.
                    </p>
                @endif
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 h-fit space-y-4 text-sm">
            <div>
                <p class="text-gray-500">Pelanggan</p>
                <p class="mt-1 font-medium">{{ $order->customer?->name }}</p>
            </div>
            <div>
                <p class="text-gray-500">No. HP</p>
                <p class="mt-1">{{ $order->phone }}</p>
            </div>
            <div>
                <p class="text-gray-500">Alamat Pengiriman</p>
                <p class="mt-1">{{ $order->delivery_address }}</p>
            </div>
            @if ($order->notes)
                <div>
                    <p class="text-gray-500">Catatan</p>
                    <p class="mt-1">{{ $order->notes }}</p>
                </div>
            @endif
            <div>
                <p class="text-gray-500">Pembayaran</p>
                <p class="mt-1 {{ $order->payment_method === 'cod' && $order->payment_status !== 'lunas' ? 'text-amber-600 font-semibold' : '' }}">
                    {{ $order->paymentMethodLabel() }} · {{ $order->paymentStatusLabel() }}
                </p>
            </div>
        </div>
    </div>
@endsection
