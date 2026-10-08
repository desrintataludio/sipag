@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Checkout</h1>

    <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf

        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6">
                <h2 class="font-semibold mb-4">Alamat Pengiriman</h2>

                <div class="space-y-4">
                    <div>
                        <label for="delivery_address" class="block text-sm font-medium mb-1">Alamat</label>
                        <textarea id="delivery_address" name="delivery_address" rows="3" required
                                  class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">{{ old('delivery_address', $user->address) }}</textarea>
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium mb-1">No. HP / WhatsApp</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium mb-1">Catatan (opsional)</label>
                        <input type="text" id="notes" name="notes" value="{{ old('notes') }}"
                               placeholder="Contoh: titip di pos satpam"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6">
                <h2 class="font-semibold mb-4">Metode Pembayaran</h2>

                <div class="space-y-3">
                    <label class="flex items-start gap-3 rounded-lg border border-gray-200 p-4 cursor-pointer has-[:checked]:border-sky-500 has-[:checked]:bg-sky-50">
                        <input type="radio" name="payment_method" value="cod" {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }} class="mt-1">
                        <span>
                            <span class="block font-medium text-sm">COD (Bayar di Tempat)</span>
                            <span class="block text-xs text-gray-500 mt-0.5">Bayar tunai saat pesanan diterima kurir.</span>
                        </span>
                    </label>

                    <label class="flex items-start gap-3 rounded-lg border border-gray-200 p-4 cursor-pointer has-[:checked]:border-sky-500 has-[:checked]:bg-sky-50">
                        <input type="radio" name="payment_method" value="transfer" {{ old('payment_method') === 'transfer' ? 'checked' : '' }} class="mt-1">
                        <span>
                            <span class="block font-medium text-sm">Transfer Bank</span>
                            <span class="block text-xs text-gray-500 mt-0.5">Transfer ke rekening BCA 1234567890 a.n. SIPAG, lalu tunggu verifikasi penjual.</span>
                        </span>
                    </label>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 h-fit">
            <h2 class="font-semibold mb-4">Ringkasan Pesanan</h2>

            <ul class="space-y-2 text-sm mb-4">
                @foreach ($items as $item)
                    <li class="flex justify-between">
                        <span>{{ $item['product']->name }} × {{ $item['qty'] }}</span>
                        <span>Rp {{ number_format($item['product']->price * $item['qty'], 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="flex justify-between border-t border-gray-200 pt-4 mb-4">
                <span class="text-gray-500 text-sm">Total</span>
                <span class="font-bold text-lg text-sky-700">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>

            <button type="submit"
                    class="w-full rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-sky-700">
                Buat Pesanan
            </button>
        </div>
    </form>
@endsection
