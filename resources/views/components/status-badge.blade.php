@props(['status'])

@php
    $styles = match ($status) {
        \App\Models\Order::STATUS_MENUNGGU => 'bg-yellow-100 text-yellow-800',
        \App\Models\Order::STATUS_DISETUJUI => 'bg-blue-100 text-blue-800',
        \App\Models\Order::STATUS_DIPROSES => 'bg-indigo-100 text-indigo-800',
        \App\Models\Order::STATUS_SIAP_DIANTAR => 'bg-cyan-100 text-cyan-800',
        \App\Models\Order::STATUS_DALAM_PERJALANAN => 'bg-orange-100 text-orange-800',
        \App\Models\Order::STATUS_SELESAI => 'bg-green-100 text-green-800',
        \App\Models\Order::STATUS_DITOLAK => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-700',
    };
    $label = \App\Models\Order::statusLabels()[$status] ?? $status;
@endphp

<span {{ $attributes->class(['inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium whitespace-nowrap', $styles]) }}>{{ $label }}</span>
