@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')
    <h1 class="text-xl font-semibold text-center mb-1">Daftar Akun Pelanggan</h1>
    <p class="text-sm text-gray-500 text-center mb-6">Sudah punya akun? <a href="{{ route('login') }}" class="text-sky-600 hover:underline">Masuk</a></p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium mb-1">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium mb-1">No. HP / WhatsApp</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
        </div>

        <div>
            <label for="address" class="block text-sm font-medium mb-1">Alamat Pengiriman</label>
            <textarea id="address" name="address" rows="2" required
                      class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">{{ old('address') }}</textarea>
        </div>

        <div>
            <label for="password" class="block text-sm font-medium mb-1">Password</label>
            <input type="password" id="password" name="password" required
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium mb-1">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
        </div>

        <button type="submit" class="w-full rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-sky-700">
            Daftar
        </button>
    </form>
@endsection
