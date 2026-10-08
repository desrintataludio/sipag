<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk') - SIPAG</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-sky-50 flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <a href="{{ route('products.index') }}" class="mb-6 flex items-center justify-center gap-2 font-semibold text-xl text-sky-700">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-sky-600 text-white">💧</span>
            SIPAG
        </a>
        <p class="mb-4 text-center text-xs text-gray-500">Sistem Informasi Pemesanan Air Galon</p>

        <div class="rounded-2xl bg-white shadow-sm border border-gray-200 p-6">
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>
