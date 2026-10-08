@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Dashboard</h1>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <a href="{{ route('admin.orders.index', ['status' => \App\Models\Order::STATUS_MENUNGGU]) }}"
           class="rounded-2xl border border-gray-200 bg-white p-5 hover:border-yellow-300">
            <p class="text-sm text-gray-500">Pesanan Baru</p>
            <p class="mt-2 text-3xl font-bold text-yellow-600">{{ $newOrders }}</p>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => \App\Models\Order::STATUS_DIPROSES]) }}"
           class="rounded-2xl border border-gray-200 bg-white p-5 hover:border-indigo-300">
            <p class="text-sm text-gray-500">Sedang Diproses</p>
            <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $processingOrders }}</p>
        </a>
        <a href="{{ route('admin.delivery.index') }}"
           class="rounded-2xl border border-gray-200 bg-white p-5 hover:border-cyan-300">
            <p class="text-sm text-gray-500">Siap Diantar</p>
            <p class="mt-2 text-3xl font-bold text-cyan-600">{{ $readyOrders }}</p>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => \App\Models\Order::STATUS_SELESAI]) }}"
           class="rounded-2xl border border-gray-200 bg-white p-5 hover:border-green-300">
            <p class="text-sm text-gray-500">Selesai</p>
            <p class="mt-2 text-3xl font-bold text-green-600">{{ $doneOrders }}</p>
        </a>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8 text-sm">
        <div class="rounded-2xl border border-gray-200 bg-white p-5">
            <p class="text-gray-500">Pendapatan (Selesai)</p>
            <p class="mt-1 font-semibold text-sky-700">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <a href="{{ route('admin.payments.index') }}" class="rounded-2xl border border-gray-200 bg-white p-5 hover:border-amber-300">
            <p class="text-gray-500">Pembayaran Menunggu Verifikasi</p>
            <p class="mt-1 font-semibold {{ $pendingPayments > 0 ? 'text-amber-600' : '' }}">{{ $pendingPayments }}</p>
        </a>
        <div class="rounded-2xl border border-gray-200 bg-white p-5">
            <p class="text-gray-500">Produk Aktif</p>
            <p class="mt-1 font-semibold">{{ $productCount }}</p>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-sky-600 hover:underline">Kelola produk →</a>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5">
            <p class="text-gray-500">Pelanggan Terdaftar</p>
            <p class="mt-1 font-semibold">{{ $customerCount }}</p>
        </div>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h2 class="font-semibold">Pesanan Menunggu Persetujuan</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-sky-600 hover:underline">Semua pesanan</a>
        </div>

        @if ($newList->isEmpty())
            <p class="p-6 text-sm text-gray-500">Tidak ada pesanan baru.</p>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($newList as $order)
                    <li class="flex items-center justify-between px-6 py-4 text-sm">
                        <div>
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-medium text-sky-700 hover:underline">{{ $order->code }}</a>
                            <p class="text-gray-500">{{ $order->customer?->name }} · {{ $order->items_count }} galon · {{ $order->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            <x-status-badge :status="$order->status" />
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
