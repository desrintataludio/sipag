@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Riwayat Pesanan</h1>

    @if ($orders->isEmpty())
        <div class="rounded-xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
            Riwayat masih kosong.
        </div>
    @else
        <div class="space-y-4">
            @foreach ($orders as $order)
                <a href="{{ route('orders.show', $order) }}"
                   class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-2xl border border-gray-200 bg-white p-5 hover:border-sky-300">
                    <div>
                        <p class="font-semibold">{{ $order->code }}</p>
                        <p class="text-sm text-gray-500">
                            {{ $order->created_at->translatedFormat('d M Y, H:i') }} · {{ $order->items_count }} galon
                        </p>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="font-semibold text-sky-700">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        <x-status-badge :status="$order->status" />
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
@endsection
