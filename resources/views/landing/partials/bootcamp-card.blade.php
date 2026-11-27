<a href="{{ route('bootcamp.detail', $bootcamp->slug) }}" class="group card flex flex-col overflow-hidden transition duration-300 hover:-translate-y-1 hover:shadow-lift">
    <div class="relative h-44 overflow-hidden">
        @if ($bootcamp->thumbnail)
            <img src="{{ Storage::url($bootcamp->thumbnail) }}" alt="{{ $bootcamp->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
        @else
            <div class="relative flex h-full items-center justify-center overflow-hidden bg-sage-600">
                <x-rings class="h-[420px] w-[420px] text-white" />
                <x-icon name="academic" class="relative h-12 w-12 text-gold-300" />
            </div>
        @endif
        <div class="absolute left-4 top-4 flex gap-1.5">
            <span class="{{ $bootcamp->statusBadge() }}">{{ $bootcamp->statusLabel() }}</span>
            @if ($bootcamp->is_free)
                <span class="badge tone-accent">Gratis</span>
            @endif
        </div>
    </div>
    <div class="flex flex-1 flex-col p-6">
        <p class="text-xs font-bold uppercase tracking-wider text-brick-500">{{ $bootcamp->categoryLabel() }} · {{ $bootcamp->formatLabel() }}</p>
        <h3 class="mt-2 text-lg font-bold leading-snug text-navy-900 group-hover:text-brick-600">{{ $bootcamp->title }}</h3>
        <div class="mt-4 space-y-1.5 text-sm text-navy-500">
            <p class="flex items-center gap-2"><x-icon name="calendar" class="h-4 w-4 text-gold-600" /> {{ $bootcamp->scheduleLabel() }}</p>
            @if ($bootcamp->mentor_name)
                <p class="flex items-center gap-2"><x-icon name="user" class="h-4 w-4 text-gold-600" /> {{ $bootcamp->mentor_name }}</p>
            @endif
        </div>
        <div class="mt-auto flex items-center justify-between border-t border-navy-100 pt-4 text-sm">
            <span class="font-extrabold text-navy-900">@if ($bootcamp->is_free) Gratis @else @rupiah($bootcamp->fee) @endif</span>
            <span class="font-semibold text-navy-400">Sisa {{ $bootcamp->available_slots }} kursi</span>
        </div>
    </div>
</a>
