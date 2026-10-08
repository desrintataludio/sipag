@extends('layouts.app')

@section('title', 'Pengiriman')

@section('content')
    <h1 class="text-2xl font-semibold mb-2">Pengiriman</h1>
    <p class="text-sm text-gray-500 mb-6">Pesanan siap diantar dan sedang dalam perjalanan.</p>

    @if ($orders->isEmpty())
        <div class="rounded-xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
            Tidak ada pesanan untuk dikirim saat ini.
        </div>
    @else
        <div class="space-y-4">
            @foreach ($orders as $order)
                <div class="rounded-2xl border border-gray-200 bg-white p-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-sky-700 hover:underline">{{ $order->code }}</a>
                            <p class="text-sm text-gray-500">{{ $order->customer?->name }} · {{ $order->items_count }} galon · Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-400">{{ $order->delivery_address }}</p>
                        </div>
                        <x-status-badge :status="$order->status" />
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-3 text-sm">
                        @if ($order->status === \App\Models\Order::STATUS_SIAP_DIANTAR)
                            @if ($order->courier_id)
                                <span class="text-gray-600">Kurir: <strong>{{ $order->courier->name }}</strong>
                                    {{ $order->accepted_at ? '· tugas diterima' : '· menunggu kurir menerima' }}</span>
                            @else
                                <form method="POST" action="{{ route('admin.orders.assign', $order) }}" class="flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="courier_id" required class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                                        <option value="">Pilih kurir...</option>
                                        @foreach ($couriers as $courier)
                                            <option value="{{ $courier->id }}">{{ $courier->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-lg bg-orange-600 px-4 py-2 text-sm font-medium text-white hover:bg-orange-700">Kirim Tugas</button>
                                </form>
                            @endif
                        @else
                            <span class="text-gray-600">Kurir: <strong>{{ $order->courier?->name }}</strong> · sedang dalam perjalanan</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
@endsection
