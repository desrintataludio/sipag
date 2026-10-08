<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - SIPAG</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    @auth
        @php
            $user = auth()->user();
            $unread = $user->notifications()->whereNull('read_at')->count();
        @endphp
        <nav class="bg-white border-b border-gray-200">
            <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ $user->dashboardPath() }}" class="flex items-center gap-2 font-semibold text-lg text-sky-700">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-sky-600 text-white text-sm">💧</span>
                    SIPAG
                </a>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm">
                    @if ($user->isPelanggan())
                        <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-sky-700 {{ request()->routeIs('products.index') ? 'font-semibold text-sky-700' : '' }}">Beranda</a>
                        <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-sky-700 {{ request()->routeIs('orders.index') ? 'font-semibold text-sky-700' : '' }}">Pesanan Saya</a>
                        <a href="{{ route('orders.history') }}" class="text-gray-600 hover:text-sky-700 {{ request()->routeIs('orders.history') ? 'font-semibold text-sky-700' : '' }}">Riwayat</a>
                    @elseif ($user->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-sky-700 {{ request()->routeIs('admin.dashboard') ? 'font-semibold text-sky-700' : '' }}">Dashboard</a>
                        <a href="{{ route('admin.orders.index') }}" class="text-gray-600 hover:text-sky-700 {{ request()->routeIs('admin.orders.*') ? 'font-semibold text-sky-700' : '' }}">Pesanan</a>
                        <a href="{{ route('admin.payments.index') }}" class="text-gray-600 hover:text-sky-700 {{ request()->routeIs('admin.payments.*') ? 'font-semibold text-sky-700' : '' }}">Pembayaran</a>
                        <a href="{{ route('admin.delivery.index') }}" class="text-gray-600 hover:text-sky-700 {{ request()->routeIs('admin.delivery.*') ? 'font-semibold text-sky-700' : '' }}">Pengiriman</a>
                    @else
                        <a href="{{ route('kurir.dashboard') }}" class="text-gray-600 hover:text-sky-700 {{ request()->routeIs('kurir.dashboard') ? 'font-semibold text-sky-700' : '' }}">Dashboard</a>
                        <a href="{{ route('kurir.tasks.index') }}" class="text-gray-600 hover:text-sky-700 {{ request()->routeIs('kurir.tasks.index') || request()->routeIs('kurir.tasks.show') ? 'font-semibold text-sky-700' : '' }}">Tugas Pengantaran</a>
                        <a href="{{ route('kurir.tasks.history') }}" class="text-gray-600 hover:text-sky-700 {{ request()->routeIs('kurir.tasks.history') ? 'font-semibold text-sky-700' : '' }}">Riwayat</a>
                    @endif

                    <a href="{{ route('notifications.index') }}" class="relative text-gray-600 hover:text-sky-700 {{ request()->routeIs('notifications.*') ? 'font-semibold text-sky-700' : '' }}">
                        Notifikasi
                        @if ($unread > 0)
                            <span class="absolute -top-2 -right-3 inline-flex items-center justify-center h-4 min-w-4 px-1 rounded-full bg-red-500 text-white text-[10px] leading-none">{{ $unread }}</span>
                        @endif
                    </a>
                    <a href="{{ route('profile.show') }}" class="text-gray-600 hover:text-sky-700 {{ request()->routeIs('profile.*') ? 'font-semibold text-sky-700' : '' }}">Profil</a>

                    <span class="hidden md:inline text-gray-300">|</span>
                    <span class="hidden md:inline text-gray-700">{{ $user->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-red-600">Keluar</button>
                    </form>
                </div>
            </div>
        </nav>
    @else
        <nav class="bg-white border-b border-gray-200">
            <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
                <a href="{{ route('products.index') }}" class="flex items-center gap-2 font-semibold text-lg text-sky-700">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-sky-600 text-white text-sm">💧</span>
                    SIPAG
                </a>
                <div class="flex items-center gap-4 text-sm">
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-sky-700">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-sky-600 px-4 py-2 text-white hover:bg-sky-700">Daftar</a>
                </div>
            </div>
        </nav>
    @endauth

    <main class="max-w-6xl mx-auto px-4 py-8">
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-gray-200 py-6 text-center text-sm text-gray-400">
        SIPAG — Sistem Informasi Pemesanan Air Galon &copy; {{ date('Y') }}
    </footer>
</body>
</html>
