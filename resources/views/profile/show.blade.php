@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="max-w-xl">
        <h1 class="text-2xl font-semibold mb-6">Profil Saya</h1>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 mb-6">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-sky-100 text-xl font-bold text-sky-700">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <p class="font-semibold">{{ $user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    <p class="text-xs mt-1 inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-gray-600 capitalize">{{ $user->role }}</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="rounded-2xl border border-gray-200 bg-white p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium mb-1">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium mb-1">No. HP / WhatsApp</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
            </div>

            <div>
                <label for="address" class="block text-sm font-medium mb-1">Alamat</label>
                <textarea id="address" name="address" rows="3"
                          class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">{{ old('address', $user->address) }}</textarea>
            </div>

            <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">
                Simpan Perubahan
            </button>
        </form>
    </div>
@endsection
