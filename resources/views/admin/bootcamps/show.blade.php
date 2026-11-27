@extends('layouts.admin')

@section('title', $bootcamp->title)
@section('page-title', $bootcamp->title)
@section('breadcrumb', 'Bootcamp')

@section('actions')
    @if ($bootcamp->status !== 'draft')
        <a href="{{ route('bootcamp.detail', $bootcamp->slug) }}" target="_blank" class="btn btn-ghost btn-sm"><x-icon name="external" class="h-4 w-4" /> Halaman publik</a>
    @endif
    <a href="{{ route('admin.bootcamps.edit', $bootcamp) }}" class="btn btn-outline btn-sm"><x-icon name="pencil" class="h-4 w-4" /> Ubah</a>
    <form method="POST" action="{{ route('admin.bootcamps.destroy', $bootcamp) }}" onsubmit="return confirm('Hapus bootcamp ini?')">
        @csrf @method('DELETE')
        <button class="btn btn-danger btn-sm"><x-icon name="trash" class="h-4 w-4" /></button>
    </form>
@endsection

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Status" :value="$bootcamp->statusLabel()" icon="academic" tone="sage" />
        <x-stat-card label="Jadwal" :value="$bootcamp->scheduleLabel()" icon="calendar" tone="gold" />
        <x-stat-card label="Peserta diterima" :value="($bootcamp->max_participants - $bootcamp->available_slots).' / '.$bootcamp->max_participants" icon="users" tone="navy" />
        <x-stat-card label="Biaya" :value="$bootcamp->is_free ? 'Gratis' : 'Rp'.number_format($bootcamp->fee, 0, ',', '.')" icon="cash" tone="brick" />
    </div>

    <div class="card mt-6 overflow-hidden">
        <div class="card-header">
            <h2 class="card-title">Pendaftar</h2>
            <x-filter-tabs :options="\App\Models\BootcampRegistration::STATUS_LABELS" />
        </div>
        @if ($registrations->isEmpty())
            <x-empty-state icon="users" title="Belum ada pendaftar" />
        @else
            <div class="divide-y divide-navy-100">
                @foreach ($registrations as $registration)
                    <div x-data="{ open: false }">
                        <div class="flex flex-wrap items-center gap-4 px-6 py-4">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-navy-100 text-xs font-bold text-navy-700">{{ $registration->user->initials() }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-navy-900">{{ $registration->user->name }}</p>
                                <p class="text-xs text-navy-400">{{ $registration->registration_code }} · {{ $registration->user->member?->memberTypeLabel() ?? 'Non-member' }} · daftar {{ $registration->created_at->locale('id')->diffForHumans() }}</p>
                            </div>
                            <span class="{{ $registration->statusBadge() }}">{{ $registration->statusLabel() }}</span>
                            @if ($registration->payableAmount() > 0)
                                <span class="{{ $registration->paymentBadge() }}">{{ $registration->paymentStatusLabel() }}</span>
                            @endif
                            <div class="flex gap-1.5">
                                @if ($registration->status === 'pending')
                                    <form method="POST" action="{{ route('admin.bootcamp.registration.status', $registration) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="approved"><button class="btn btn-success btn-sm">Terima</button></form>
                                    <form method="POST" action="{{ route('admin.bootcamp.registration.status', $registration) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button class="btn btn-danger btn-sm">Tolak</button></form>
                                @elseif ($registration->status === 'approved')
                                    <form method="POST" action="{{ route('admin.bootcamp.registration.status', $registration) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="attended"><button class="btn btn-primary btn-sm">Hadir</button></form>
                                @endif
                                @if (in_array($registration->status, ['approved', 'attended'], true))
                                    <form method="POST" action="{{ route('admin.bootcamp.registration.status', $registration) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="completed"><button class="btn btn-gold btn-sm">Lulus</button></form>
                                @endif
                                <button @click="open = !open" class="btn btn-ghost btn-sm" aria-label="Detail"><x-icon name="chevron-down" class="h-4 w-4 transition" x-bind:class="open && 'rotate-180'" /></button>
                            </div>
                        </div>
                        <div x-show="open" x-cloak x-transition class="grid gap-6 bg-cream-50 px-6 py-5 md:grid-cols-2">
                            <div>
                                <p class="dl-term">Motivasi</p>
                                <p class="mt-1 whitespace-pre-line text-sm text-navy-700">{{ $registration->motivation ?: '—' }}</p>
                            </div>
                            @if ($registration->payableAmount() > 0)
                                <x-admin.payment-panel :payable="$registration" :action="route('admin.bootcamp.registration.payment', $registration)" waive-label="Beri Beasiswa" />
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="border-t border-navy-100 px-6 py-4">{{ $registrations->links() }}</div>
        @endif
    </div>
@endsection
