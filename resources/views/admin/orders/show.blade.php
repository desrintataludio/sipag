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
                            <span>{{ $item->product_name }} × {{ $item->qty }} <span class="text-gray-400">@ Rp {{ number_format($item->price, 0, ',', '.') }}</span></span>
                            <span class="font-medium">Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="flex justify-between border-t border-gray-200 pt-4 mt-2">
                    <span class="text-gray-500 text-sm">Total</span>
                    <span class="font-bold text-lg text-sky-700">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>

            @php
                $flow = \App\Models\Order::flow();
                $currentIdx = array_search($order->status, $flow, true);
            @endphp

            <div class="rounded-2xl border border-gray-200 bg-white p-6">
                <h2 class="font-semibold mb-4">Kelola Status Pesanan</h2>

                <div class="flex flex-wrap gap-3">
                    @if ($order->status === \App\Models\Order::STATUS_MENUNGGU)
                        <form method="POST" action="{{ route('admin.orders.approve', $order) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">✔ Setujui Pesanan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.orders.reject', $order) }}"
                              onsubmit="return confirm('Tolak pesanan ini? Stok akan dikembalikan.')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg border border-red-300 px-4 py-2 text-sm text-red-600 hover:bg-red-50">✕ Tolak</button>
                        </form>
                    @endif

                    @if ($order->status === \App\Models\Order::STATUS_DISETUJUI)
                        <form method="POST" action="{{ route('admin.orders.process', $order) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Mulai Diproses</button>
                        </form>
                    @endif

                    @if ($order->status === \App\Models\Order::STATUS_DIPROSES)
                        <form method="POST" action="{{ route('admin.orders.ready', $order) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg bg-cyan-600 px-4 py-2 text-sm font-medium text-white hover:bg-cyan-700">Tandai Siap Diantar</button>
                        </form>
                    @endif

                    @if ($order->status === \App\Models\Order::STATUS_SIAP_DIANTAR)
                        @if ($order->courier_id)
                            <p class="text-sm text-gray-600">Tugas sudah dikirim ke kurir: <strong>{{ $order->courier->name }}</strong>
                                {{ $order->accepted_at ? '(diterima '.$order->accepted_at->diffForHumans().')' : '(menunggu kurir menerima tugas)' }}</p>
                        @else
                            <form method="POST" action="{{ route('admin.orders.assign', $order) }}" class="flex flex-wrap gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="courier_id" required class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                                    <option value="">Pilih kurir...</option>
                                    @foreach ($couriers as $courier)
                                        <option value="{{ $courier->id }}">{{ $courier->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="rounded-lg bg-orange-600 px-4 py-2 text-sm font-medium text-white hover:bg-orange-700">Kirim Tugas ke Kurir</button>
                            </form>
                        @endif
                    @endif

                    @if ($order->payment_method === \App\Models\Order::PAYMENT_TRANSFER && $order->payment_status === \App\Models\Order::PAYMENT_UNPAID && $order->status !== \App\Models\Order::STATUS_DITOLAK)
                        <form method="POST" action="{{ route('admin.payments.verify', $order) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">Verifikasi Pembayaran → Lunas</button>
                        </form>
                    @endif
                </div>

                @if ($order->status === \App\Models\Order::STATUS_DITOLAK)
                    <p class="mt-4 text-sm text-red-600">Pesanan ini ditolak.</p>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6">
                <h2 class="font-semibold mb-4">Status</h2>
                <x-status-timeline :order="$order" />
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 h-fit space-y-4 text-sm">
                <div>
                    <p class="text-gray-500">Pelanggan</p>
                    <p class="mt-1 font-medium">{{ $order->customer?->name }}</p>
                    <p class="text-gray-600">{{ $order->customer?->email }}</p>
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
