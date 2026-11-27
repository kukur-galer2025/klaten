@props(['options', 'param' => 'status', 'counts' => null, 'allLabel' => 'Semua'])

@php
    $current = request($param);
@endphp

<div {{ $attributes->merge(['class' => 'flex gap-1 overflow-x-auto rounded-full bg-cream-200/70 p-1']) }}>
    <a href="{{ request()->fullUrlWithQuery([$param => null, 'page' => null]) }}" class="pill-tab {{ blank($current) ? 'active' : '' }}">
        {{ $allLabel }}
        @if ($counts)
            <span class="opacity-60">{{ $counts->sum() }}</span>
        @endif
    </a>
    @foreach ($options as $value => $label)
        <a href="{{ request()->fullUrlWithQuery([$param => $value, 'page' => null]) }}" class="pill-tab {{ (string) $current === (string) $value ? 'active' : '' }}">
            {{ $label }}
            @if ($counts && ($counts[$value] ?? 0) > 0)
                <span class="opacity-60">{{ $counts[$value] }}</span>
            @endif
        </a>
    @endforeach
</div>
