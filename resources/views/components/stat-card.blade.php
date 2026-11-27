@props(['label', 'value', 'icon' => 'chart', 'tone' => 'navy', 'hint' => null, 'href' => null])

@php
    $tones = [
        'navy' => 'bg-navy-50 text-navy-700',
        'brick' => 'bg-brick-50 text-brick-600',
        'gold' => 'bg-gold-50 text-gold-700',
        'sage' => 'bg-sage-50 text-sage-600',
    ];
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'card card-body flex items-start gap-4 transition'.($href ? ' hover:-translate-y-0.5 hover:shadow-lift' : '')]) }}>
    <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl {{ $tones[$tone] ?? $tones['navy'] }}">
        <x-icon :name="$icon" class="h-5 w-5" />
    </div>
    <div class="min-w-0">
        <p class="text-xs font-semibold uppercase tracking-wider text-navy-300">{{ $label }}</p>
        <p class="mt-1 break-words text-xl font-extrabold leading-tight tracking-tight text-navy-900 2xl:text-2xl">{{ $value }}</p>
        @if ($hint)
            <p class="mt-0.5 text-xs text-navy-400">{{ $hint }}</p>
        @endif
    </div>
</{{ $tag }}>
