<article class="group card overflow-hidden transition duration-300 hover:-translate-y-1 hover:shadow-lift">
    <div class="relative h-48 overflow-hidden">
        @if ($room->photo)
            <img src="{{ Storage::url($room->photo) }}" alt="{{ $room->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
        @else
            <div class="relative flex h-full items-center justify-center overflow-hidden bg-navy-900">
                <x-rings class="h-[420px] w-[420px] text-white" />
                <x-icon name="home" class="relative h-12 w-12 text-gold-400" />
            </div>
        @endif
        <span class="{{ $room->statusBadge() }} absolute left-4 top-4">{{ $room->statusLabel() }}</span>
    </div>
    <div class="p-6">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="text-lg font-bold text-navy-900">{{ $room->name }}</h3>
                <p class="mt-0.5 text-sm text-navy-400">{{ $room->typeLabel() }} · Lantai {{ $room->floor }} · {{ $room->capacity }} orang</p>
            </div>
            <span class="rounded-lg bg-cream-100 px-2 py-1 font-mono text-xs font-bold text-navy-500">{{ $room->room_number }}</span>
        </div>
        @if ($room->facilityList())
            <div class="mt-4 flex flex-wrap gap-1.5">
                @foreach (array_slice($room->facilityList(), 0, 4) as $facility)
                    <span class="rounded-full bg-cream-100 px-2.5 py-1 text-xs font-medium text-navy-500">{{ $facility }}</span>
                @endforeach
            </div>
        @endif
        <div class="mt-5 flex items-end justify-between border-t border-navy-100 pt-4">
            <div>
                <p class="text-xl font-extrabold text-navy-900">@rupiah($room->price_per_night)<span class="text-sm font-medium text-navy-400">/malam</span></p>
                <p class="text-xs text-navy-400">@rupiah($room->price_per_month) per bulan</p>
            </div>
            <a href="{{ auth()->check() ? route('member.bookings.create', ['room' => $room->id]) : route('login') }}" class="btn btn-primary btn-sm">Pesan</a>
        </div>
    </div>
</article>
