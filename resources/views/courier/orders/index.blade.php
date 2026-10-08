@extends('layouts.app')

@section('title', 'Tugas Pengantaran')

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Tugas Pengantaran</h1>

    <div class="rounded-2xl border border-gray-200 bg-white overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-6 py-3 font-medium">Kode</th>
                    <th class="px-6 py-3 font-medium">Pelanggan</th>
                    <th class="px-6 py-3 font-medium">Galon</th>
                    <th class="px-6 py-3 font-medium">Pembayaran</th>
                    <th class="px-6 py-3 font-medium">Status</th>
                    <th class="px-6 py-3 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($orders as $order)
                    <tr>
                        <td class="px-6 py-4">
                            <a href="{{ route('kurir.tasks.show', $order) }}" class="font-medium text-sky-700 hover:underline">{{ $order->code }}</a>
                            <p class="text-xs text-gray-500">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
                        </td>
                        <td class="px-6 py-4">
                            {{ $order->customer?->name }}
                            <p class="text-xs text-gray-500">{{ $order->delivery_address }}</p>
                        </td>
                        <td class="px-6 py-4">{{ $order->items_count }}</td>
                        <td class="px-6 py-4">
                            {{ $order->payment_method === 'transfer' ? 'Transfer' : 'COD' }}
                            <span class="block text-xs {{ $order->payment_status === 'lunas' ? 'text-green-600' : 'text-amber-600' }}">{{ $order->paymentStatusLabel() }}</span>
                        </td>
                        <td class="px-6 py-4"><x-status-badge :status="$order->status" /></td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('kurir.tasks.show', $order) }}" class="text-sky-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada tugas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
@endsection
