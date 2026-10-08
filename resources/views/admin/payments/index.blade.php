@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
    <h1 class="text-2xl font-semibold mb-2">Pembayaran</h1>
    <p class="text-sm text-gray-500 mb-6">Pesanan metode transfer yang menunggu verifikasi.</p>

    <div class="rounded-2xl border border-gray-200 bg-white overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-6 py-3 font-medium">Kode</th>
                    <th class="px-6 py-3 font-medium">Pelanggan</th>
                    <th class="px-6 py-3 font-medium">Total Transfer</th>
                    <th class="px-6 py-3 font-medium">Status Pesanan</th>
                    <th class="px-6 py-3 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($orders as $order)
                    <tr>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-medium text-sky-700 hover:underline">{{ $order->code }}</a>
                            <p class="text-xs text-gray-500">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
                        </td>
                        <td class="px-6 py-4">
                            {{ $order->customer?->name }}
                            <p class="text-xs text-gray-500">{{ $order->customer?->phone }}</p>
                        </td>
                        <td class="px-6 py-4 font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-6 py-4"><x-status-badge :status="$order->status" /></td>
                        <td class="px-6 py-4 text-right">
                            <form method="POST" action="{{ route('admin.payments.verify', $order) }}" class="inline"
                                  onsubmit="return confirm('Konfirmasi pembayaran {{ $order->code }} lunas?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="rounded-lg bg-green-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-green-700">Verifikasi Lunas</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Tidak ada pembayaran menunggu verifikasi. 🎉</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
@endsection
