@extends('layouts.admin')

@section('title', $profile->name)
@section('page-title', $profile->name)
@section('breadcrumb', 'Jejaring / '.$profile->typeLabel())

@section('actions')
    <a href="{{ route('admin.network.edit', $profile) }}" class="btn btn-outline btn-sm"><x-icon name="pencil" class="h-4 w-4" /> Ubah</a>
    <form method="POST" action="{{ route('admin.network.destroy', $profile) }}" onsubmit="return confirm('Hapus profil ini dari jejaring?')">
        @csrf @method('DELETE')
        <button class="btn btn-danger btn-sm"><x-icon name="trash" class="h-4 w-4" /></button>
    </form>
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-8">
            <div class="card overflow-hidden">
                <div class="relative flex flex-wrap items-center gap-5 overflow-hidden bg-navy-900 p-6">
                    <x-rings class="-right-32 -top-32 h-[400px] w-[400px] text-white" />
                    <x-network-avatar :profile="$profile" size="relative h-20 w-20 text-xl" />
                    <div class="relative min-w-0 flex-1">
                        <div class="flex flex-wrap gap-1.5">
                            <span class="{{ $profile->typeBadge() }}">{{ $profile->typeLabel() }}</span>
                            <span class="{{ $profile->statusBadge() }}">{{ $profile->statusLabel() }}</span>
                            @if ($profile->is_public)
                                <span class="badge bg-white/10 text-white ring-white/20"><x-icon name="globe" class="h-3 w-3" /> Publik</span>
                            @endif
                        </div>
                        <h2 class="mt-2 text-2xl font-extrabold text-white">{{ $profile->name }}</h2>
                        <p class="text-sm text-navy-300">{{ $profile->headline() }}</p>
                    </div>
                </div>
                <div class="card-body">
                    <dl class="dl-grid">
                        <div><dt class="dl-term">Email</dt><dd class="dl-detail">{{ $profile->email ?: '—' }}</dd></div>
                        <div><dt class="dl-term">Telepon</dt><dd class="dl-detail">{{ $profile->phone ?: '—' }}</dd></div>
                        @if ($profile->type === 'mitra')
                            <div><dt class="dl-term">Narahubung</dt><dd class="dl-detail">{{ $profile->contact_person ?: '—' }}</dd></div>
                            <div><dt class="dl-term">Situs web</dt><dd class="dl-detail">@if ($profile->website)<a href="{{ $profile->website }}" target="_blank" rel="noopener" class="text-brick-600 hover:underline">{{ $profile->website }}</a>@else — @endif</dd></div>
                        @else
                            <div class="sm:col-span-2">
                                <dt class="dl-term">Keahlian</dt>
                                <dd class="mt-2 flex flex-wrap gap-1.5">
                                    @forelse ($profile->expertiseList() as $skill)
                                        <span class="rounded-full bg-sage-50 px-2.5 py-1 text-xs font-semibold text-sage-700">{{ $skill }}</span>
                                    @empty
                                        <span class="dl-detail">—</span>
                                    @endforelse
                                </dd>
                            </div>
                            <div><dt class="dl-term">Ketersediaan</dt><dd class="dl-detail">{{ $profile->availability ?: '—' }}</dd></div>
                            <div><dt class="dl-term">Kontak untuk member</dt><dd class="dl-detail">{{ $profile->share_contact ? 'Boleh ditampilkan' : 'Tidak ditampilkan' }}</dd></div>
                        @endif
                        <div class="sm:col-span-2"><dt class="dl-term">Bentuk kontribusi</dt><dd class="dl-detail whitespace-pre-line font-normal">{{ $profile->contribution_offer ?: '—' }}</dd></div>
                        @if ($profile->bio)
                            <div class="sm:col-span-2"><dt class="dl-term">Profil</dt><dd class="dl-detail whitespace-pre-line font-normal">{{ $profile->bio }}</dd></div>
                        @endif
                        @if ($profile->notes)
                            <div class="sm:col-span-2"><dt class="dl-term">Catatan</dt><dd class="dl-detail font-normal">{{ $profile->notes }}</dd></div>
                        @endif
                    </dl>
                </div>
                <div class="flex flex-wrap gap-2 border-t border-navy-100 px-6 py-4">
                    @if (in_array($profile->status, ['pending', 'inactive'], true))
                        <form method="POST" action="{{ route('admin.network.verify', $profile) }}">@csrf @method('PATCH')<button class="btn btn-success"><x-icon name="check" class="h-4 w-4" /> {{ $profile->status === 'pending' ? 'Terima & Aktifkan' : 'Aktifkan Kembali' }}</button></form>
                    @endif
                    @if ($profile->status === 'pending')
                        <x-reason-modal :action="route('admin.network.reject', $profile)" label="Tolak" title="Tolak pendaftaran" description="Catatan disimpan untuk arsip internal." />
                    @elseif ($profile->status === 'active')
                        <x-reason-modal :action="route('admin.network.deactivate', $profile)" label="Nonaktifkan" title="Nonaktifkan profil" description="Profil akan disembunyikan dari website dan direktori mentor." submit="Nonaktifkan" icon="lock" />
                    @endif
                </div>
            </div>

            {{-- Kontribusi --}}
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2 class="card-title">Log kontribusi</h2>
                        <p class="muted">Total {{ number_format((float) $profile->contributions->sum('hours'), 1, ',', '.') }} jam · {{ number_format((int) $profile->contributions->sum('beneficiaries'), 0, ',', '.') }} penerima manfaat</p>
                    </div>
                </div>
                @forelse ($profile->contributions as $contribution)
                    <div class="flex items-start gap-4 border-t border-navy-100 px-6 py-4 first:border-t-0">
                        <div class="w-12 flex-shrink-0 rounded-xl bg-cream-100 py-1.5 text-center">
                            <p class="text-[10px] font-bold uppercase text-brick-500">{{ $contribution->contributed_on->locale('id')->isoFormat('MMM') }}</p>
                            <p class="text-lg font-extrabold leading-none text-navy-900">{{ $contribution->contributed_on->format('d') }}</p>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-navy-900">{{ $contribution->activity }}</p>
                            <p class="text-xs text-navy-400">
                                {{ $contribution->hours ? number_format((float) $contribution->hours, 1, ',', '.').' jam' : '' }}
                                {{ $contribution->beneficiaries ? '· '.$contribution->beneficiaries.' penerima manfaat' : '' }}
                                · dicatat {{ $contribution->recordedBy?->name ?? 'sistem' }}
                            </p>
                            @if ($contribution->notes)
                                <p class="mt-1 text-sm text-navy-500">{{ $contribution->notes }}</p>
                            @endif
                        </div>
                        @unless ($contribution->mentoring_session_id)
                            <form method="POST" action="{{ route('admin.network.contributions.destroy', $contribution) }}" onsubmit="return confirm('Hapus catatan kontribusi?')">
                                @csrf @method('DELETE')
                                <button class="rounded-lg p-1.5 text-navy-300 hover:bg-brick-50 hover:text-brick-600" aria-label="Hapus"><x-icon name="trash" class="h-4 w-4" /></button>
                            </form>
                        @endunless
                    </div>
                @empty
                    <x-empty-state icon="clock" title="Belum ada kontribusi tercatat" />
                @endforelse
            </div>

            @if ($profile->type === 'mentor')
                <div class="card">
                    <div class="card-header"><h2 class="card-title">Sesi mentoring</h2></div>
                    @forelse ($profile->mentoringSessions as $session)
                        <a href="{{ auth()->user()->canAccess('bootcamp') ? route('admin.mentoring.show', $session) : '#' }}" class="flex items-center gap-4 border-t border-navy-100 px-6 py-3.5 first:border-t-0 hover:bg-cream-50">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-navy-800">{{ $session->topic }}</p>
                                <p class="text-xs text-navy-400">{{ $session->user->name }} · {{ $session->created_at->locale('id')->isoFormat('D MMM Y') }}</p>
                            </div>
                            <span class="{{ $session->statusBadge() }}">{{ $session->statusLabel() }}</span>
                        </a>
                    @empty
                        <x-empty-state icon="chat" title="Belum ada permintaan sesi" />
                    @endforelse
                </div>
            @endif
        </div>

        <div class="space-y-6 lg:col-span-4">
            @if ($profile->status === 'active')
                <form method="POST" action="{{ route('admin.network.contributions.store', $profile) }}" class="card">
                    @csrf
                    <div class="card-header"><h2 class="card-title">Catat kontribusi</h2></div>
                    <div class="card-body space-y-4">
                        <x-field name="activity" label="Kegiatan" required>
                            <input id="activity" type="text" name="activity" value="{{ old('activity') }}" required class="input" placeholder="{{ $profile->type === 'mitra' ? 'Sponsor 2 kamar bulan Desember' : 'Piket penerimaan tamu' }}">
                        </x-field>
                        <x-field name="contributed_on" label="Tanggal" required>
                            <input id="contributed_on" type="date" name="contributed_on" value="{{ old('contributed_on', today()->toDateString()) }}" max="{{ today()->toDateString() }}" required class="input">
                        </x-field>
                        <div class="grid grid-cols-2 gap-3">
                            <x-field name="hours" label="Jam">
                                <input id="hours" type="number" name="hours" value="{{ old('hours') }}" min="0" step="0.5" class="input">
                            </x-field>
                            <x-field name="beneficiaries" label="Penerima manfaat">
                                <input id="beneficiaries" type="number" name="beneficiaries" value="{{ old('beneficiaries') }}" min="0" class="input">
                            </x-field>
                        </div>
                        <x-field name="notes" label="Catatan">
                            <textarea id="notes" name="notes" rows="2" class="input">{{ old('notes') }}</textarea>
                        </x-field>
                        <button class="btn btn-primary w-full"><x-icon name="plus" class="h-4 w-4" /> Simpan Kontribusi</button>
                        @if ($profile->type === 'mitra')
                            <p class="text-xs text-navy-400">Dukungan berupa uang dicatat lewat menu Donasi & Sponsor agar masuk buku kas.</p>
                        @endif
                    </div>
                </form>
            @endif

            <div class="card card-body text-sm">
                <h2 class="card-title">Riwayat</h2>
                <dl class="mt-4 space-y-3">
                    <div class="flex justify-between gap-3"><dt class="text-navy-400">Mendaftar</dt><dd class="font-semibold text-navy-800">{{ $profile->created_at->locale('id')->isoFormat('D MMM Y') }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-navy-400">Bergabung</dt><dd class="font-semibold text-navy-800">{{ $profile->joined_at?->locale('id')->isoFormat('D MMM Y') ?? '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-navy-400">Diverifikasi</dt><dd class="font-semibold text-navy-800">{{ $profile->verifiedBy?->name ?? '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-navy-400">Persetujuan data</dt><dd class="font-semibold text-navy-800">{{ $profile->data_consent_at?->locale('id')->isoFormat('D MMM Y') ?? 'Input pengurus' }}</dd></div>
                </dl>
                @if ($profile->user?->member && auth()->user()->canAccess('singgah'))
                    <a href="{{ route('admin.members.show', $profile->user->member) }}" class="btn btn-outline btn-sm mt-4 w-full">Juga member: {{ $profile->user->member->memberNumber() }}</a>
                @elseif ($profile->user)
                    <p class="mt-4 rounded-xl bg-cream-100 p-3 text-xs text-navy-500">Terhubung dengan akun {{ $profile->user->email }}</p>
                @endif
            </div>
        </div>
    </div>
@endsection
