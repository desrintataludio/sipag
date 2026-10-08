@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <div class="max-w-xl">
        <h1 class="text-2xl font-semibold mb-6">Edit Produk</h1>

        <form method="POST" action="{{ route('admin.products.update', $product) }}" class="rounded-2xl border border-gray-200 bg-white p-6 space-y-4">
            @csrf
            @method('PUT')

            @include('admin.products.form')

            <div class="flex gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">Perbarui</button>
                <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
