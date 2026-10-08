@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-semibold">Beranda</h1>
            <p class="text-sm text-gray-500 mt-1">Pilih air galon, tentukan jumlah, lalu pesan.</p>
        </div>

        <form method="GET" action="{{ route('products.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk..."
                   class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
            <button type="submit" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm hover:bg-gray-50">Cari</button>
        </form>
    </div>

    @if ($products->isEmpty())
        <div class="rounded-xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
            Tidak ada produk ditemukan.
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($products as $product)
                <div class="flex flex-col rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="mb-4 flex h-28 items-center justify-center rounded-xl bg-sky-50 text-5xl">💧</div>

                    <h2 class="font-semibold text-lg">{{ $product->name }}</h2>
                    <p class="mt-1 text-sm text-gray-500 line-clamp-2">{{ $product->description }}</p>

                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-lg font-bold text-sky-700">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <span class="text-xs {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $product->stock > 0 ? 'Stok: '.$product->stock : 'Habis' }}
                        </span>
                    </div>

                    @auth
                        @if (auth()->user()->isPelanggan())
                            @if ($product->stock > 0)
                                <form method="POST" action="{{ route('cart.store') }}" class="mt-4 flex gap-2">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}"
                                           class="w-20 rounded-lg border border-gray-300 px-2 py-2 text-sm">
                                    <button type="submit"
                                            class="flex-1 rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">
                                        + Keranjang
                                    </button>
                                </form>
                            @else
                                <button disabled class="mt-4 w-full rounded-lg bg-gray-200 px-4 py-2 text-sm text-gray-500">Stok Habis</button>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="mt-4 block rounded-lg bg-sky-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-sky-700">
                            Masuk untuk Pesan
                        </a>
                    @endauth
                </div>
            @endforeach
        </div>
    @endif
@endsection
