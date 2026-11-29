@props(['status'])
@php
    $color = match($status) {
        'Habis' => 'bg-red-100 text-red-800',
        'Menipis' => 'bg-amber-100 text-amber-900',
        default => 'bg-emerald-100 text-emerald-900',
    };
@endphp
<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $color }}">{{ $status }}</span>
