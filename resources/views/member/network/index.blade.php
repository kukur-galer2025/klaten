@extends('layouts.member')

@section('title', 'Jejaring & Mentoring')

@section('content')
    <div x-data="{ open: {{ $errors->any() ? 'true' : 'false' }}, mentorId: '{{ old('network_profile_id') }}', mentorName: '' }">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow">Pusat Koneksi</p>
                <h1 class="heading-lg mt-1">Jejaring & mentoring</h1>
                <p class="muted mt-2">Temukan mentor yang tepat untuk usaha dan karier Anda.</p>
            </div>
            <a href="{{ route('network') }}" class="btn btn-outline">Halaman jejaring publik <x-icon name="external" class="h-4 w-4" /></a>
        </div>

        {{-- Sesi saya --}}
        @if ($sessions->isNotEmpty())
            <div class="card mt-8">
                <div class="card-header"><h2 class="card-title">Sesi mentoring saya</h2></div>
                <ul class="divide-y divide-navy-100">
                    @foreach ($sessions as $session)
                        <li class="flex flex-wrap items-center gap-4 px-6 py-4">
                            <x-network-avatar :profile="$session->mentor" size="h-11 w-11 text-xs" />
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-navy-900">{{ $session->topic }}</p>
                                <p class="text-xs text-navy-400">bersama {{ $session->mentor->name }} · {{ $session->formatLabel() }} · {{ $session->session_code }}</p>
                                @if ($session->status === 'scheduled')
                                    <p class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm font-semibold text-navy-700">
                                        <span class="flex items-center gap-1.5"><x-icon name="calendar" class="h-4 w-4 text-gold-600" />{{ $session->scheduled_at->locale('id')->isoFormat('dddd, D MMM Y · HH:mm') }}</span>
                                        <span class="flex items-center gap-1.5"><x-icon name="map-pin" class="h-4 w-4 text-gold-600" />
                                            @if (\Illuminate\Support\Str::startsWith($session->location, 'http'))
                                                <a href="{{ $session->location }}" target="_blank" rel="noopener" class="text-brick-600 underline">Tautan meeting</a>
                                            @else
                                                {{ $session->location }}
                                            @endif
                                        </span>
                                    </p>
                                @elseif ($session->status === 'declined' && $session->notes)
                                    <p class="mt-1 text-sm text-brick-700">{{ $session->notes }}</p>
                                @endif
                            </div>
                            <span class="{{ $session->statusBadge() }}">{{ $session->statusLabel() }}</span>
                            @if ($session->isOpen())
                                <form method="POST" action="{{ route('member.mentoring.cancel', $session) }}" onsubmit="return confirm('Batalkan sesi mentoring ini?')">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-ghost btn-sm text-brick-600">Batalkan</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Direktori mentor --}}
        <div class="mt-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <h2 class="heading-md">Direktori mentor <span class="text-navy-300">({{ $mentors->count() }})</span></h2>
            <form method="GET" class="relative">
                <x-icon name="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-navy-300" />
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari keahlian, nama, instansi…" class="input w-72 pl-9">
            </form>
        </div>

        @if ($mentors->isEmpty())
            <div class="card mt-5">
                <x-empty-state icon="bulb" title="{{ request('search') ? 'Mentor tidak ditemukan' : 'Belum ada mentor aktif' }}" description="Kenal profesional yang ingin berbagi? Ajak mereka bergabung sebagai mentor.">
                    <a href="{{ route('network', ['sebagai' => 'mentor']) }}#gabung" class="btn btn-primary btn-sm">Rekomendasikan mentor</a>
                </x-empty-state>
            </div>
        @else
            <div class="mt-5 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($mentors as $mentor)
                    <div class="card flex flex-col p-6">
                        <div class="flex items-start gap-4">
                            <x-network-avatar :profile="$mentor" size="h-14 w-14 text-base" />
                            <div class="min-w-0">
                                <h3 class="font-bold text-navy-900">{{ $mentor->name }}</h3>
                                <p class="text-sm text-navy-400">{{ $mentor->headline() }}</p>
                                @if ($mentor->completed_sessions_count > 0)
                                    <p class="mt-1 flex items-center gap-1 text-xs font-semibold text-gold-700"><x-icon name="star" class="h-3.5 w-3.5" /> {{ $mentor->completed_sessions_count }} sesi selesai</p>
                                @endif
                            </div>
                        </div>
                        <div class="mt-4 flex flex-wrap gap-1.5">
                            @foreach ($mentor->expertiseList() as $skill)
                                <span class="rounded-full bg-sage-50 px-2.5 py-1 text-xs font-semibold text-sage-700">{{ $skill }}</span>
                            @endforeach
                        </div>
                        @if ($mentor->bio)
                            <p class="mt-4 line-clamp-3 text-sm text-navy-500">{{ $mentor->bio }}</p>
                        @endif
                        <div class="mt-auto space-y-1.5 pt-5 text-xs text-navy-500">
                            @if ($mentor->availability)
                                <p class="flex items-center gap-2"><x-icon name="clock" class="h-4 w-4 text-navy-300" />{{ $mentor->availability }}</p>
                            @endif
                            @if ($mentor->share_contact && $canRequest)
                                @if ($mentor->email)
                                    <p class="flex items-center gap-2"><x-icon name="mail" class="h-4 w-4 text-navy-300" /><a href="mailto:{{ $mentor->email }}" class="hover:text-brick-600">{{ $mentor->email }}</a></p>
                                @endif
                                @if ($mentor->phone)
                                    <p class="flex items-center gap-2"><x-icon name="phone" class="h-4 w-4 text-navy-300" />{{ $mentor->phone }}</p>
                                @endif
                            @endif
                        </div>
                        @if ($canRequest)
                            <button type="button" @click="mentorId = '{{ $mentor->id }}'; mentorName = @js($mentor->name); open = true" class="btn btn-primary btn-sm mt-5 w-full">
                                <x-icon name="chat" class="h-4 w-4" /> Ajukan Sesi Mentoring
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Berkontribusi --}}
        <div class="relative mt-12 overflow-hidden rounded-3xl bg-navy-900 p-8 md:p-10">
            <x-rings class="-right-40 -top-40 h-[520px] w-[520px] text-white" />
            <div class="relative grid gap-8 lg:grid-cols-2 lg:items-center">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-gold-400">Berkontribusi</p>
                    <h2 class="mt-3 text-2xl font-extrabold text-white">Giliran Anda berbagi</h2>
                    <p class="mt-2 text-navy-200">Jadilah mentor atau relawan untuk generasi berikutnya warga Klaten di Jakarta.</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('network', ['sebagai' => 'mentor']) }}#gabung" class="btn btn-gold">Daftar Mentor</a>
                        <a href="{{ route('network', ['sebagai' => 'relawan']) }}#gabung" class="btn btn-glass">Daftar Relawan</a>
                    </div>
                </div>
                @if ($myProfiles->isNotEmpty())
                    <div class="space-y-3">
                        @foreach ($myProfiles as $profile)
                            <div class="flex items-center justify-between gap-3 rounded-2xl bg-white/10 px-5 py-4 backdrop-blur">
                                <div>
                                    <p class="font-bold text-white">{{ $profile->typeLabel() }}</p>
                                    <p class="text-xs text-navy-300">Didaftarkan {{ $profile->created_at->locale('id')->isoFormat('D MMM Y') }}</p>
                                </div>
                                <span class="{{ $profile->statusBadge() }}">{{ $profile->statusLabel() }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Modal permintaan --}}
        @if ($canRequest)
            <template x-teleport="body">
                <div x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4" @keydown.escape.window="open = false">
                    <div x-show="open" x-transition.opacity class="absolute inset-0 bg-navy-950/60 backdrop-blur-sm" @click="open = false"></div>
                    <form x-show="open" x-transition method="POST" action="{{ route('member.mentoring.store') }}" class="relative w-full max-w-lg rounded-2xl bg-white p-6 shadow-lift">
                        @csrf
                        <input type="hidden" name="network_profile_id" :value="mentorId">
                        <h3 class="text-lg font-bold text-navy-900">Ajukan sesi mentoring</h3>
                        <p class="mt-1 text-sm text-navy-400" x-show="mentorName">bersama <span class="font-semibold text-navy-700" x-text="mentorName"></span></p>
                        @error('network_profile_id')<p class="error">{{ $message }}</p>@enderror
                        <div class="mt-5 space-y-4">
                            <x-field name="topic" label="Topik" required>
                                <input id="topic" type="text" name="topic" value="{{ old('topic') }}" required class="input" placeholder="Contoh: Strategi harga produk kuliner">
                            </x-field>
                            <x-field name="description" label="Ceritakan kebutuhan Anda" required>
                                <textarea id="description" name="description" rows="4" required class="input" placeholder="Kondisi usaha saat ini, tantangan, dan hasil yang diharapkan…">{{ old('description') }}</textarea>
                            </x-field>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <x-field name="preferred_date" label="Tanggal yang diinginkan">
                                    <input id="preferred_date" type="date" name="preferred_date" value="{{ old('preferred_date') }}" min="{{ today()->toDateString() }}" class="input">
                                </x-field>
                                <x-field name="format" label="Format" required>
                                    <select id="format" name="format" class="input">
                                        @foreach (\App\Models\MentoringSession::FORMATS as $value => $label)
                                            <option value="{{ $value }}" @selected(old('format') === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </x-field>
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end gap-2">
                            <button type="button" @click="open = false" class="btn btn-outline">Batal</button>
                            <button type="submit" class="btn btn-accent">Kirim Permintaan</button>
                        </div>
                    </form>
                </div>
            </template>
        @endif
    </div>
@endsection
