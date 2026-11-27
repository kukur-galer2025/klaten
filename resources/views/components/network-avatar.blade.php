@props(['profile', 'size' => 'h-12 w-12 text-sm'])

@php
    $tone = match ($profile->type) {
        'mentor' => 'bg-sage-500 text-white',
        'relawan' => 'bg-brick-500 text-white',
        'mitra' => 'bg-gold-400 text-navy-950',
        default => 'bg-navy-700 text-white',
    };
    $shape = $profile->type === 'mitra' ? 'rounded-xl' : 'rounded-full';
@endphp

@if ($profile->photo)
    <img src="{{ Storage::url($profile->photo) }}" alt="{{ $profile->name }}" {{ $attributes->merge(['class' => "{$size} {$shape} flex-shrink-0 bg-white object-cover ring-1 ring-navy-100"]) }}>
@else
    <span {{ $attributes->merge(['class' => "{$size} {$shape} {$tone} flex flex-shrink-0 items-center justify-center font-extrabold"]) }}>{{ $profile->initials() }}</span>
@endif
