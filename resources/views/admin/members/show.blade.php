@extends('layouts.admin')

@section('title', $member->full_name)
@section('page-title', $member->full_name)
@section('breadcrumb', 'Member / '.$member->memberNumber())

@section('actions')
    <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-outline btn-sm"><x-icon name="pencil" class="h-4 w-4" /> Ubah</a>
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Data diri</h2>
                    <span class="{{ $member->statusBadge() }}">{{ $member->statusLabel() }}</span>
                </div>
                <div class="card-body">
                    <dl class="dl-grid">
                        <div><dt class="dl-term">NIK</dt><dd class="dl-detail font-mono">{{ $member->nik }}</dd></div>
                        <div><dt class="dl-term">Kategori</dt><dd class="dl-detail">{{ $member->memberTypeLabel() }}</dd></div>
                        <div><dt class="dl-term">Telepon</dt><dd class="dl-detail">{{ $member->phone ?: '—' }}</dd></div>
                        <div><dt class="dl-term">Email</dt><dd class="dl-detail">{{ $member->user?->email }}</dd></div>
                        <div><dt class="dl-term">Asal</dt><dd class="dl-detail">{{ $member->origin_city ?: '—' }}</dd></div>
                        <div><dt class="dl-term">Domisili</dt><dd class="dl-detail">{{ $member->current_city ?: '—' }}</dd></div>
                        <div><dt class="dl-term">Pekerjaan</dt><dd class="dl-detail">{{ $member->occupation ?: '—' }}</dd></div>
                        <div><dt class="dl-term">Instansi / usaha</dt><dd class="dl-detail">{{ $member->institution ?: '—' }}</dd></div>
                        <div class="sm:col-span-2"><dt class="dl-term">Alamat</dt><dd class="dl-detail">{{ $member->address ?: '—' }}</dd></div>
                        <div><dt class="dl-term">Persetujuan data</dt><dd class="dl-detail">{{ $member->data_consent_at?->locale('id')->isoFormat('D MMM Y, HH:mm') ?? 'Belum' }}</dd></div>
                        <div><dt class="dl-term">Diverifikasi</dt><dd class="dl-detail">{{ $member->verifiedBy ? $member->verifiedBy->name.' · '.$member->joined_at?->locale('id')->isoFormat('D MMM Y') : '—' }}</dd></div>
                        @if ($member->notes)
                            <div class="sm:col-span-2"><dt class="dl-term">Catatan</dt><dd class="dl-detail font-normal">{{ $member->notes }}</dd></div>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="card-title">Riwayat layanan</h2></div>
                <div class="divide-y divide-navy-100">
                    @foreach ($member->bookings as $booking)
                        <a href="{{ route('admin.bookings.show', $booking) }}" class="flex items-center gap-3 px-6 py-3 hover:bg-cream-50">
                            <x-icon name="home" class="h-4 w-4 text-brick-500" />
                            <span class="flex-1 text-sm text-navy-700">Rumah singgah · {{ $booking->room->name }} · {{ $booking->check_in->locale('id')->isoFormat('D MMM Y') }}</span>
                            <span class="{{ $booking->statusBadge() }}">{{ $booking->statusLabel() }}</span>
                        </a>
                    @endforeach
                    @foreach ($member->user?->virtualOffices ?? [] as $virtualOffice)
                        <div class="flex items-center gap-3 px-6 py-3">
                            <x-icon name="building" class="h-4 w-4 text-gold-600" />
                            <span class="flex-1 text-sm text-navy-700">Virtual office · {{ $virtualOffice->business_name }} ({{ $virtualOffice->planLabel() }})</span>
                            <span class="{{ $virtualOffice->statusBadge() }}">{{ $virtualOffice->statusLabel() }}</span>
                        </div>
                    @endforeach
                    @foreach ($member->user?->coworkingReservations ?? [] as $reservation)
                        <div class="flex items-center gap-3 px-6 py-3">
                            <x-icon name="desk" class="h-4 w-4 text-sage-500" />
                            <span class="flex-1 text-sm text-navy-700">Coworking · {{ $reservation->spaceTypeLabel() }} · {{ $reservation->reservation_date->locale('id')->isoFormat('D MMM Y') }}</span>
                            <span class="{{ $reservation->statusBadge() }}">{{ $reservation->statusLabel() }}</span>
                        </div>
                    @endforeach
                    @foreach ($member->user?->bootcampRegistrations ?? [] as $registration)
                        <div class="flex items-center gap-3 px-6 py-3">
                            <x-icon name="academic" class="h-4 w-4 text-navy-500" />
                            <span class="flex-1 text-sm text-navy-700">Bootcamp · {{ $registration->bootcamp->title }}</span>
                            <span class="{{ $registration->statusBadge() }}">{{ $registration->statusLabel() }}</span>
                        </div>
                    @endforeach
                    @if ($member->bookings->isEmpty() && empty($member->user?->virtualOffices->count()) && empty($member->user?->coworkingReservations->count()) && empty($member->user?->bootcampRegistrations->count()))
                        <x-empty-state icon="sparkles" title="Belum memakai layanan" />
                    @endif
                </div>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-4">
            <div class="card card-body space-y-3">
                <h2 class="card-title">Verifikasi</h2>
                @if ($member->id_card_photo)
                    <a href="{{ route('admin.files.show', $member->id_card_photo) }}" target="_blank" rel="noopener" class="group block overflow-hidden rounded-xl border border-navy-100">
                        <img src="{{ route('admin.files.show', $member->id_card_photo) }}" alt="KTP {{ $member->full_name }}" class="h-40 w-full object-cover transition group-hover:scale-105">
                    </a>
                    <p class="text-xs text-navy-400">Foto KTP tersimpan privat — jangan diunduh ke perangkat pribadi.</p>
                @else
                    <p class="rounded-xl bg-cream-100 p-3 text-sm text-navy-500">Member belum mengunggah foto KTP. Verifikasi dapat dilakukan dengan memeriksa KTP asli saat datang.</p>
                @endif

                @if ($member->status !== 'active')
                    <form method="POST" action="{{ route('admin.members.verify', $member) }}">
                        @csrf @method('PATCH')
                        <button class="btn btn-success w-full"><x-icon name="check" class="h-4 w-4" /> Verifikasi & Aktifkan</button>
                    </form>
                @endif
                @if ($member->status === 'pending')
                    <x-reason-modal :action="route('admin.members.reject', $member)" label="Tolak Pendaftaran" title="Tolak pendaftaran member" description="Jelaskan data yang perlu diperbaiki agar member dapat mengirim ulang." button-class="btn btn-danger w-full" />
                @endif
            </div>

            <form method="POST" action="{{ route('admin.members.destroy', $member) }}" onsubmit="return confirm('Hapus data member ini? Akun pengguna tetap ada.')">
                @csrf @method('DELETE')
                <button class="btn btn-ghost btn-sm w-full text-brick-600"><x-icon name="trash" class="h-4 w-4" /> Hapus data member</button>
            </form>
        </div>
    </div>
@endsection
