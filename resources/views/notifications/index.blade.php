@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">Notifikasi</h1>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="text-sm text-sky-600 hover:underline">Tandai semua sudah dibaca</button>
        </form>
    </div>

    @if ($notifications->isEmpty())
        <div class="rounded-xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
            Belum ada notifikasi.
        </div>
    @else
        <div class="space-y-3">
            @foreach ($notifications as $notification)
                <div class="rounded-2xl border {{ $notification->read_at ? 'border-gray-200 bg-white' : 'border-sky-200 bg-sky-50' }} p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-semibold text-sm {{ $notification->read_at ? 'text-gray-700' : 'text-sky-900' }}">
                                {{ $notification->title }}
                                @unless ($notification->read_at)
                                    <span class="ml-1 inline-block h-2 w-2 rounded-full bg-sky-500 align-middle"></span>
                                @endunless
                            </p>
                            <p class="text-sm text-gray-600 mt-0.5">{{ $notification->message }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>

                        @if ($notification->url)
                            <form method="POST" action="{{ route('notifications.read', $notification) }}" class="shrink-0">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-sm text-sky-600 hover:underline whitespace-nowrap">Lihat →</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">{{ $notifications->links() }}</div>
    @endif
@endsection
