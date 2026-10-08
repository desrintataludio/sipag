@extends('layouts.app')

@section('title', 'Daftar Pesanan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h1 class="text-2xl font-semibold">Daftar Pesanan</h1>

        <div class="flex flex-wrap gap-2 text-sm">
            @php $statuses = ['' => 'Semua'] + \App\Models\Order::statusLabels(); @endphp
            @foreach ($statuses as $value => $label)
                <a href="{{ route('admin.orders.index', $value ? ['status' => $value] : []) }}"
                   class="rounded-lg px-3 py-1.5 border {{ request('status') === $value ? 'bg-sky-600 border-sky-600 text-white' : 'border-gray-300 text-gray-600 hover:bg-gray-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-6 py-3 font-medium">Kode</th>
                    <th class="px-6 py-3 font-medium">Pelanggan</th>
                    <th class="px-6 py-3 font-medium">Galon</th>
                    <th class="px-6 py-3 font-medium">Total</th>
                    <th class="px-6 py-3 font-medium">Pembayaran</th>
                    <th class="px-6 py-3 font-medium">Status</th>
                    <th class="px-6 py-3 font-medium">Kurir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($orders as $order)
                    <tr>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-medium text-sky-700 hover:underline">{{ $order->code }}</a>
                            <p class="text-xs text-gray-500">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
                        </td>
                        <td class="px-6 py-4">{{ $order->customer?->name }}</td>
                        <td class="px-6 py-4">{{ $order->items_count }}</td>
                        <td class="px-6 py-4 font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            {{ $order->payment_method === 'transfer' ? 'Transfer' : 'COD' }}
                            <span class="block text-xs {{ $order->payment_status === 'lunas' ? 'text-green-600' : 'text-amber-600' }}">{{ $order->paymentStatusLabel() }}</span>
                        </td>
                        <td class="px-6 py-4"><x-status-badge :status="$order->status" /></td>
                        <td class="px-6 py-4 text-gray-600">{{ $order->courier?->name ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">Tidak ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
@endsection
