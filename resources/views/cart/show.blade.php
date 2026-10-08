@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Keranjang Belanja</h1>

    @if ($items->isEmpty())
        <div class="rounded-xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
            Keranjang kosong. <a href="{{ route('products.index') }}" class="text-sky-600 hover:underline">Belanja sekarang</a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-4">
                @foreach ($items as $item)
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4 rounded-2xl border border-gray-200 bg-white p-4">
                        <div class="flex-1">
                            <h2 class="font-semibold">{{ $item['product']->name }}</h2>
                            <p class="text-sm text-gray-500">Rp {{ number_format($item['product']->price, 0, ',', '.') }} / item</p>
                        </div>

                        <form method="POST" action="{{ route('cart.update', $item['product']) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="qty" value="{{ $item['qty'] }}" min="0" max="{{ $item['product']->stock }}"
                                   class="w-20 rounded-lg border border-gray-300 px-2 py-1.5 text-sm">
                            <button type="submit" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm hover:bg-gray-50">Update</button>
                        </form>

                        <div class="text-right font-semibold w-32">
                            Rp {{ number_format($item['product']->price * $item['qty'], 0, ',', '.') }}
                        </div>

                        <form method="POST" action="{{ route('cart.destroy', $item['product']) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-500 hover:text-red-700">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 h-fit">
                <h2 class="font-semibold mb-4">Ringkasan</h2>
                <div class="flex justify-between text-sm mb-4">
                    <span class="text-gray-500">Total ({{ $items->sum(fn ($i) => $i['qty']) }} item)</span>
                    <span class="font-bold text-lg text-sky-700">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('checkout.create') }}"
                   class="block rounded-lg bg-sky-600 px-4 py-2.5 text-center text-sm font-medium text-white hover:bg-sky-700">
                    Checkout
                </a>
            </div>
        </div>
    @endif
@endsection
