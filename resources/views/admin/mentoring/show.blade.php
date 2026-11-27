@extends('layouts.admin')

@section('title', 'Sesi '.$session->session_code)
@section('page-title', $session->topic)
@section('breadcrumb', 'Sesi Mentoring / '.$session->session_code)

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Permintaan</h2>
                    <span class="{{ $session->statusBadge() }}">{{ $session->statusLabel() }}</span>
                </div>
                <div class="card-body">
                    <p class="whitespace-pre-line text-navy-700">{{ $session->description }}</p>
                    <dl class="dl-grid mt-6">
                        <div><dt class="dl-term">Format</dt><dd class="dl-detail">{{ $session->formatLabel() }}</dd></div>
                        <div><dt class="dl-term">Tanggal yang diinginkan</dt><dd class="dl-detail">{{ $session->preferred_date?->locale('id')->isoFormat('dddd, D MMMM Y') ?? 'Fleksibel' }}</dd></div>
                        @if ($session->scheduled_at)
                            <div><dt class="dl-term">Jadwal</dt><dd class="dl-detail">{{ $session->scheduled_at->locale('id')->isoFormat('dddd, D MMMM Y · HH:mm') }}</dd></div>
                            <div><dt class="dl-term">Tempat / tautan</dt><dd class="dl-detail break-all">{{ $session->location }}</dd></div>
                        @endif
                        @if ($session->duration_hours)
                            <div><dt class="dl-term">Durasi</dt><dd class="dl-detail">{{ number_format((float) $session->duration_hours, 1, ',', '.') }} jam</dd></div>
                        @endif
                        @if ($session->notes)
                            <div class="sm:col-span-2"><dt class="dl-term">Catatan</dt><dd class="dl-detail font-normal">{{ $session->notes }}</dd></div>
                        @endif
                        <div><dt class="dl-term">Ditangani</dt><dd class="dl-detail">{{ $session->handledBy?->name ?? '—' }}</dd></div>
                    </dl>
                </div>
            </div>

            @if ($session->isOpen())
                <form method="POST" action="{{ route('admin.mentoring.schedule', $session) }}" class="card">
                    @csrf @method('PATCH')
                    <div class="card-header">
                        <h2 class="card-title">{{ $session->status === 'scheduled' ? 'Ubah jadwal' : 'Jadwalkan sesi' }}</h2>
                        <p class="muted">Koordinasikan dulu dengan mentor</p>
                    </div>
                    <div class="card-body grid gap-5 sm:grid-cols-2">
                        <x-field name="scheduled_at" label="Tanggal & jam" required>
                            <input id="scheduled_at" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $session->scheduled_at?->format('Y-m-d\TH:i') ?? ($session->preferred_date ? $session->preferred_date->format('Y-m-d').'T19:00' : '')) }}" required class="input">
                        </x-field>
                        <x-field name="location" :label="$session->format === 'online' ? 'Tautan meeting' : 'Ruang pertemuan'" required>
                            <input id="location" type="text" name="location" value="{{ old('location', $session->location ?? ($session->format === 'offline' ? 'Ruang Rapat Klaten Shelter 89' : '')) }}" required class="input" placeholder="{{ $session->format === 'online' ? 'https://meet…' : '' }}">
                        </x-field>
                        <x-field name="notes" label="Catatan untuk member" class="sm:col-span-2">
                            <textarea id="notes" name="notes" rows="2" class="input">{{ old('notes', $session->notes) }}</textarea>
                        </x-field>
                    </div>
                    <div class="flex flex-wrap justify-end gap-2 border-t border-navy-100 px-6 py-4">
                        <x-reason-modal :action="route('admin.mentoring.decline', $session)" label="Tidak dapat dilayani" title="Sesi tidak dapat dilayani" description="Jelaskan alasannya atau sarankan mentor lain." />
                        <button class="btn btn-primary"><x-icon name="calendar" class="h-4 w-4" /> Simpan Jadwal</button>
                    </div>
                </form>
            @endif

            @if ($session->status === 'scheduled')
                <form method="POST" action="{{ route('admin.mentoring.complete', $session) }}" class="card">
                    @csrf @method('PATCH')
                    <div class="card-header">
                        <h2 class="card-title">Tandai selesai</h2>
                        <p class="muted">Jam mentor dicatat sebagai kontribusi</p>
                    </div>
                    <div class="card-body grid gap-5 sm:grid-cols-3">
                        <x-field name="duration_hours" label="Durasi (jam)" required>
                            <input id="duration_hours" type="number" name="duration_hours" value="{{ old('duration_hours', 1.5) }}" min="0.5" max="12" step="0.5" required class="input">
                        </x-field>
                        <x-field name="notes" label="Ringkasan hasil sesi" class="sm:col-span-2">
                            <input id="complete_notes" type="text" name="notes" class="input" placeholder="Tindak lanjut yang disepakati…">
                        </x-field>
                    </div>
                    <div class="flex justify-end border-t border-navy-100 px-6 py-4">
                        <button class="btn btn-success"><x-icon name="check" class="h-4 w-4" /> Sesi Selesai</button>
                    </div>
                </form>
            @endif
        </div>

        <div class="space-y-6 lg:col-span-4">
            <div class="card card-body">
                <p class="dl-term">Mentor</p>
                <div class="mt-3 flex items-center gap-3">
                    <x-network-avatar :profile="$session->mentor" />
                    <div class="min-w-0">
                        <p class="font-bold text-navy-900">{{ $session->mentor->name }}</p>
                        <p class="truncate text-xs text-navy-400">{{ $session->mentor->headline() }}</p>
                    </div>
                </div>
                <div class="mt-4 space-y-1.5 text-sm text-navy-600">
                    @if ($session->mentor->email)<p class="flex items-center gap-2"><x-icon name="mail" class="h-4 w-4 text-navy-300" />{{ $session->mentor->email }}</p>@endif
                    @if ($session->mentor->phone)<p class="flex items-center gap-2"><x-icon name="phone" class="h-4 w-4 text-navy-300" />{{ $session->mentor->phone }}</p>@endif
                    @if ($session->mentor->availability)<p class="flex items-center gap-2"><x-icon name="clock" class="h-4 w-4 text-navy-300" />{{ $session->mentor->availability }}</p>@endif
                </div>
                @if (auth()->user()->canAccess('jejaring'))
                    <a href="{{ route('admin.network.show', $session->mentor) }}" class="btn btn-outline btn-sm mt-4 w-full">Profil mentor</a>
                @endif
            </div>

            <div class="card card-body">
                <p class="dl-term">Member</p>
                <div class="mt-3 flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-gold-400 text-sm font-extrabold text-navy-950">{{ $session->user->initials() }}</span>
                    <div>
                        <p class="font-bold text-navy-900">{{ $session->user->name }}</p>
                        <p class="text-xs text-navy-400">{{ $session->user->member?->memberTypeLabel() }} · {{ $session->user->member?->phone ?? $session->user->email }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
