@extends('layouts.member')

@section('title', 'Dashboard')

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Kartu anggota --}}
        <div class="relative overflow-hidden rounded-3xl bg-navy-900 p-7 text-white shadow-lift lg:col-span-5">
            <x-rings class="-right-36 -top-36 h-[420px] w-[420px] text-white" />
            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-gold-400">Kartu Anggota</p>
                    <p class="mt-1 text-sm text-navy-300">Klaten Shelter 89</p>
                </div>
                <x-brand-mark class="h-11 w-11" />
            </div>
            <p class="relative mt-10 text-2xl font-extrabold tracking-tight">{{ $member?->full_name ?? auth()->user()->name }}</p>
            <p class="relative mt-1 font-mono text-sm tracking-[0.25em] text-navy-200">{{ $member?->memberNumber() ?? '—' }}</p>
            <div class="relative mt-6 flex flex-wrap items-center gap-2">
                @if ($member)
                    <span class="{{ $member->statusBadge() }}">{{ $member->statusLabel() }}</span>
                    <span class="badge bg-white/10 text-white ring-white/20">{{ $member->memberTypeLabel() }}</span>
                @else
                    <span class="badge tone-warning">Data belum lengkap</span>
                @endif
            </div>
            @if ($member?->joined_at)
                <p class="relative mt-4 text-xs text-navy-300">Anggota sejak {{ $member->joined_at->locale('id')->isoFormat('MMMM Y') }}</p>
            @endif
        </div>

        {{-- Aksi cepat --}}
        <div class="lg:col-span-7">
            <p class="eyebrow">Halo, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }} 👋</p>
            <h1 class="heading-lg mt-1">Apa yang Anda butuhkan hari ini?</h1>
            <div class="mt-6 grid grid-cols-2 gap-4">
                @foreach ([
                    ['Pesan Kamar', 'Rumah singgah', route('member.bookings.create'), 'home', 'bg-brick-500'],
                    ['Virtual Office', 'Alamat usaha', route('member.virtual-offices.create'), 'building', 'bg-gold-400'],
                    ['Coworking', 'Reservasi ruang', route('member.coworking.create'), 'desk', 'bg-sage-500'],
                    ['Bootcamp', 'Ikuti pelatihan', route('member.bootcamp.index'), 'academic', 'bg-navy-700'],
                ] as [$title, $desc, $url, $icon, $tone])
                    <a href="{{ $url }}" class="group card flex items-center gap-4 p-5 transition hover:-translate-y-0.5 hover:shadow-lift">
                        <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl {{ $tone }} text-white transition group-hover:scale-105"><x-icon :name="$icon" /></span>
                        <span>
                            <span class="block font-bold text-navy-900">{{ $title }}</span>
                            <span class="block text-xs text-navy-400">{{ $desc }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    @if ($unpaidCount > 0)
        <div class="mt-6 flex flex-col gap-3 rounded-2xl border border-gold-200 bg-gold-50 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <x-icon name="cash" class="h-6 w-6 text-gold-700" />
                <p class="text-sm text-navy-700"><span class="font-bold">{{ $unpaidCount }} layanan</span> menunggu pembayaran. Unggah bukti transfer pada halaman detail masing-masing.</p>
            </div>
        </div>
    @endif

    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-stat-card label="Booking singgah" :value="$stats['bookings']" icon="calendar" tone="brick" :href="route('member.bookings.index')" />
        <x-stat-card label="Virtual office aktif" :value="$stats['virtual_offices']" icon="building" tone="gold" :href="route('member.virtual-offices.index')" />
        <x-stat-card label="Sesi coworking" :value="$stats['coworking']" icon="desk" tone="sage" :href="route('member.coworking.index')" />
        <x-stat-card label="Bootcamp diikuti" :value="$stats['bootcamps']" icon="academic" tone="navy" :href="route('member.bootcamp.index')" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            @if ($activeBooking)
                <a href="{{ route('member.bookings.show', $activeBooking) }}" class="card flex flex-col gap-5 overflow-hidden p-0 transition hover:shadow-lift sm:flex-row">
                    <div class="flex items-center justify-center bg-brick-500 p-6 text-white sm:w-40">
                        <div class="text-center">
                            <p class="text-xs font-semibold uppercase tracking-wider text-brick-100">Kamar</p>
                            <p class="text-3xl font-extrabold">{{ $activeBooking->room->room_number }}</p>
                        </div>
                    </div>
                    <div class="flex-1 p-6 sm:pl-0">
                        <div class="flex items-center gap-2"><span class="{{ $activeBooking->statusBadge() }}">{{ $activeBooking->statusLabel() }}</span><span class="{{ $activeBooking->paymentBadge() }}">{{ $activeBooking->paymentStatusLabel() }}</span></div>
                        <p class="mt-3 text-lg font-bold text-navy-900">{{ $activeBooking->room->name }}</p>
                        <p class="text-sm text-navy-400">{{ $activeBooking->check_in->locale('id')->isoFormat('D MMM') }} – {{ $activeBooking->check_out->locale('id')->isoFormat('D MMM Y') }} · {{ $activeBooking->durationLabel() }}</p>
                    </div>
                </a>
            @endif

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Riwayat booking</h2>
                    <a href="{{ route('member.bookings.index') }}" class="text-sm font-semibold text-brick-600">Lihat semua</a>
                </div>
                @forelse ($recentBookings as $booking)
                    <a href="{{ route('member.bookings.show', $booking) }}" class="flex items-center gap-4 border-t border-navy-100 px-6 py-4 transition first:border-t-0 hover:bg-cream-50">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-cream-100 text-navy-500"><x-icon name="home" class="h-5 w-5" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold text-navy-900">{{ $booking->room->name }}</p>
                            <p class="text-xs text-navy-400">{{ $booking->booking_code }} · {{ $booking->check_in->locale('id')->isoFormat('D MMM Y') }}</p>
                        </div>
                        <span class="{{ $booking->statusBadge() }}">{{ $booking->statusLabel() }}</span>
                    </a>
                @empty
                    <x-empty-state icon="home" title="Belum ada booking" description="Pesan kamar ketika Anda membutuhkan tempat singgah di Jakarta.">
                        <a href="{{ route('member.bookings.create') }}" class="btn btn-primary btn-sm">Pesan kamar</a>
                    </x-empty-state>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <a href="{{ route('member.network.index') }}" class="group relative block overflow-hidden rounded-2xl bg-sage-600 p-6 text-white shadow-soft transition hover:shadow-lift">
                <x-rings class="-right-28 -top-28 h-[320px] w-[320px] text-white" />
                <x-icon name="bulb" class="relative h-7 w-7 text-gold-300" />
                <p class="relative mt-3 text-lg font-extrabold">Butuh mentor?</p>
                <p class="relative mt-1 text-sm text-sage-100">Ajukan sesi dengan praktisi dan profesional di jejaring Klaten Shelter 89.</p>
                <span class="relative mt-4 inline-flex items-center gap-1.5 text-sm font-bold">Cari mentor <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" /></span>
            </a>

            <div class="card">
                <div class="card-header"><h2 class="card-title">Coworking mendatang</h2></div>
                <div class="card-body space-y-3">
                    @forelse ($upcomingReservations as $reservation)
                        <a href="{{ route('member.coworking.show', $reservation) }}" class="flex items-center gap-3 rounded-xl bg-cream-50 p-3 transition hover:bg-cream-100">
                            <div class="w-12 rounded-lg bg-white py-1.5 text-center shadow-sm">
                                <p class="text-[10px] font-bold uppercase text-brick-500">{{ $reservation->reservation_date->locale('id')->isoFormat('MMM') }}</p>
                                <p class="text-lg font-extrabold leading-none text-navy-900">{{ $reservation->reservation_date->format('d') }}</p>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-navy-800">{{ $reservation->spaceTypeLabel() }}</p>
                                <p class="text-xs text-navy-400">{{ $reservation->timeRange() }}</p>
                            </div>
                            <span class="{{ $reservation->statusBadge() }}">{{ $reservation->statusLabel() }}</span>
                        </a>
                    @empty
                        <p class="text-sm text-navy-400">Tidak ada reservasi mendatang.</p>
                    @endforelse
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="card-title">Bootcamp saya</h2></div>
                <div class="card-body space-y-3">
                    @forelse ($upcomingBootcamps as $registration)
                        <div class="rounded-xl bg-cream-50 p-3">
                            <p class="text-sm font-semibold text-navy-800">{{ $registration->bootcamp->title }}</p>
                            <div class="mt-1 flex items-center justify-between text-xs text-navy-400">
                                <span>{{ $registration->bootcamp->scheduleLabel() }}</span>
                                <span class="{{ $registration->statusBadge() }}">{{ $registration->statusLabel() }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-navy-400">Belum ada bootcamp mendatang.</p>
                        <a href="{{ route('services.bootcamp') }}" class="btn btn-outline btn-sm w-full">Jelajahi bootcamp</a>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
