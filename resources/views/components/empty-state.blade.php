@props(['icon' => 'sparkles', 'title', 'description' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center px-6 py-14 text-center']) }}>
    <div class="relative mb-5">
        <div class="absolute inset-0 scale-150 rounded-full bg-gold-100/60 blur-xl"></div>
        <div class="relative flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-gold-600 shadow-soft ring-1 ring-navy-100">
            <x-icon :name="$icon" class="h-6 w-6" />
        </div>
    </div>
    <h3 class="text-base font-bold text-navy-900">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1.5 max-w-sm text-sm text-navy-400">{{ $description }}</p>
    @endif
    @if (trim($slot) !== '')
        <div class="mt-5 flex flex-wrap justify-center gap-3">{{ $slot }}</div>
    @endif
</div>
