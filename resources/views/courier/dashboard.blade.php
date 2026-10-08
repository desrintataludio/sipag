@extends('layouts.app')

@section('title', 'Dashboard Kurir')

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Dashboard</h1>

    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="rounded-2xl border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Menunggu Diterima</p>
            <p class="mt-2 text-3xl font-bold text-yellow-600">{{ $waitingAccept }}</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Dalam Perjalanan</p>
            <p class="mt-2 text-3xl font-bold text-orange-600">{{ $inTransit }}</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Selesai Dikirim</p>
            <p class="mt-2 text-3xl font-bold text-green-600">{{ $doneCount }}</p>
        </div>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h2 class="font-semibold">Tugas Pengantaran Aktif</h2>
            <a href="{{ route('kurir.tasks.index') }}" class="text-sm text-sky-600 hover:underline">Semua tugas</a>
        </div>

        @if ($activeOrders->isEmpty())
            <p class="p-6 text-sm text-gray-500">Tidak ada tugas aktif saat ini.</p>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($activeOrders as $order)
                    <li class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-4 text-sm">
                        <div>
                            <a href="{{ route('kurir.tasks.show', $order) }}" class="font-medium text-sky-700 hover:underline">{{ $order->code }}</a>
                            <p class="text-gray-500">{{ $order->customer?->name }} · {{ $order->items_count }} galon</p>
                            <p class="text-xs text-gray-400">{{ $order->delivery_address }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            @if ($order->status === \App\Models\Order::STATUS_SIAP_DIANTAR && ! $order->accepted_at)
                                <span class="rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800">Baru</span>
                            @endif
                            <x-status-badge :status="$order->status" />
                            <a href="{{ route('kurir.tasks.show', $order) }}"
                               class="rounded-lg bg-sky-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-sky-700">Detail</a>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
