@props(['order'])

@php
    $steps = \App\Models\Order::flow();
    $currentIdx = array_search($order->status, $steps, true);
    $rejected = $order->status === \App\Models\Order::STATUS_DITOLAK;
@endphp

<ol class="space-y-3">
    @foreach ($steps as $i => $step)
        @php
            $done = $rejected ? $i === 0 : $i <= $currentIdx;
            $current = ! $rejected && $i === $currentIdx;
        @endphp
        <li class="flex items-center gap-3">
            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-semibold
                {{ $current ? 'bg-sky-600 text-white' : ($done ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-400') }}">
                {{ $done && ! $current ? '✓' : $i + 1 }}
            </span>
            <span class="text-sm {{ $current ? 'font-semibold text-sky-700' : ($done ? 'text-gray-700' : 'text-gray-400') }}">
                {{ \App\Models\Order::statusLabels()[$step] }}
            </span>
        </li>
    @endforeach

    @if ($rejected)
        <li class="flex items-center gap-3">
            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-red-500 text-white text-xs font-semibold">✕</span>
            <span class="text-sm font-semibold text-red-600">Ditolak oleh penjual</span>
        </li>
    @endif
</ol>
