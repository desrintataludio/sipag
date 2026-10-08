@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h1 class="text-xl font-semibold text-center mb-1">Masuk</h1>
    <p class="text-sm text-gray-500 text-center mb-6">Belum punya akun? <a href="{{ route('register') }}" class="text-sky-600 hover:underline">Daftar</a></p>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium mb-1">Password</label>
            <input type="password" id="password" name="password" required
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="remember" class="rounded border-gray-300">
            Ingat saya
        </label>

        <button type="submit" class="w-full rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-sky-700">
            Masuk
        </button>
    </form>

    <div class="mt-6 rounded-lg bg-gray-50 p-4 text-xs text-gray-500">
        <p class="font-medium text-gray-600 mb-1">Akun demo:</p>
        <p>Admin: admin@example.com</p>
        <p>Kurir: kurir@example.com</p>
        <p>Pelanggan: pelanggan@example.com</p>
        <p>Password: <code class="font-mono">password</code></p>
    </div>
@endsection
