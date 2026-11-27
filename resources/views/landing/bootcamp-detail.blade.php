@extends('layouts.app')

@section('title', $bootcamp->title)

@section('content')
    @php
        $member = auth()->user()?->member;
        $activeRegistration = $registration && $registration->status !== 'cancelled' ? $registration : null;
    @endphp

    <section class="bg-hero relative overflow-hidden">
        <x-rings class="-right-40 top-1/2 h-[640px] w-[640px] -translate-y-1/2 text-white" />
        <div class="container-page relative py-14 lg:py-16">
            <a href="{{ route('services.bootcamp') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-300 hover:text-white"><x-icon name="arrow-left" class="h-4 w-4" /> Semua bootcamp</a>
            <div class="mt-6 flex flex-wrap gap-2">
                <span class="{{ $bootcamp->statusBadge() }}">{{ $bootcamp->statusLabel() }}</span>
                <span class="badge bg-white/10 text-white ring-white/20">{{ $bootcamp->categoryLabel() }}</span>
                <span class="badge bg-white/10 text-white ring-white/20">{{ $bootcamp->formatLabel() }}</span>
            </div>
            <h1 class="mt-4 max-w-3xl text-4xl font-extrabold leading-tight tracking-tight text-white md:text-5xl">{{ $bootcamp->title }}</h1>
            <div class="mt-6 flex flex-wrap gap-x-8 gap-y-3 text-sm text-navy-200">
                <span class="flex items-center gap-2"><x-icon name="calendar" class="h-4 w-4 text-gold-400" />{{ $bootcamp->scheduleLabel() }}</span>
                @if ($bootcamp->start_time)
                    <span class="flex items-center gap-2"><x-icon name="clock" class="h-4 w-4 text-gold-400" />{{ substr($bootcamp->start_time, 0, 5) }}{{ $bootcamp->end_time ? ' – '.substr($bootcamp->end_time, 0, 5) : '' }} WIB</span>
                @endif
                @if ($bootcamp->location)
                    <span class="flex items-center gap-2"><x-icon name="map-pin" class="h-4 w-4 text-gold-400" />{{ $bootcamp->location }}</span>
                @endif
            </div>
        </div>
    </section>

    <section class="py-14">
        <div class="container-page grid gap-8 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-8">
                @if ($bootcamp->thumbnail)
                    <img src="{{ Storage::url($bootcamp->thumbnail) }}" alt="{{ $bootcamp->title }}" class="aspect-video w-full rounded-2xl object-cover shadow-soft">
                @endif

                <div class="card card-body">
                    <h2 class="heading-md">Tentang bootcamp</h2>
                    <div class="mt-3 whitespace-pre-line leading-relaxed text-navy-600">{{ $bootcamp->description ?: 'Deskripsi akan segera diperbarui.' }}</div>
                </div>

                @if ($bootcamp->syllabusItems())
                    <div class="card card-body">
                        <h2 class="heading-md">Materi yang dipelajari</h2>
                        <ol class="mt-5 space-y-3">
                            @foreach ($bootcamp->syllabusItems() as $item)
                                <li class="flex items-start gap-4">
                                    <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-sage-50 text-sm font-bold text-sage-700">{{ $loop->iteration }}</span>
                                    <p class="pt-1 text-navy-700">{{ $item }}</p>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                @if ($bootcamp->requirements)
                    <div class="card card-body">
                        <h2 class="heading-md">Persyaratan peserta</h2>
                        <p class="mt-3 whitespace-pre-line text-navy-600">{{ $bootcamp->requirements }}</p>
                    </div>
                @endif

                @if ($bootcamp->mentor_name)
                    <div class="card card-body flex items-center gap-5">
                        <span class="flex h-16 w-16 flex-shrink-0 items-center justify-center rounded-2xl bg-gold-400 text-xl font-extrabold text-navy-950">{{ mb_substr($bootcamp->mentor_name, 0, 1) }}</span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-navy-300">Mentor</p>
                            <p class="text-lg font-bold text-navy-900">{{ $bootcamp->mentor_name }}</p>
                            @if ($bootcamp->mentor_bio)
                                <p class="text-sm text-navy-400">{{ $bootcamp->mentor_bio }}</p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <aside class="lg:col-span-4">
                <div class="card sticky top-24 overflow-hidden">
                    <div class="bg-navy-900 p-6 text-white">
                        <p class="text-xs font-semibold uppercase tracking-wider text-navy-300">Biaya</p>
                        <p class="mt-1 text-3xl font-extrabold">@if ($bootcamp->is_free) Gratis @else @rupiah($bootcamp->fee) @endif</p>
                        <div class="mt-4">
                            <div class="flex justify-between text-xs text-navy-300"><span>Kuota terisi</span><span>{{ $bootcamp->max_participants - $bootcamp->available_slots }}/{{ $bootcamp->max_participants }}</span></div>
                            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-white/10">
                                <div class="h-full rounded-full bg-gold-400" style="width: {{ min(100, ($bootcamp->max_participants - $bootcamp->available_slots) / max(1, $bootcamp->max_participants) * 100) }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        @if ($activeRegistration)
                            <div class="rounded-xl bg-sage-50 p-4 text-sm text-sage-800">
                                <p class="font-bold">Anda sudah terdaftar</p>
                                <p class="mt-1">Status: <span class="{{ $activeRegistration->statusBadge() }}">{{ $activeRegistration->statusLabel() }}</span></p>
                            </div>
                            <a href="{{ route('member.bootcamp.index') }}" class="btn btn-primary mt-4 w-full">Lihat pendaftaran saya</a>
                        @elseif (! $bootcamp->isOpenForRegistration())
                            <div class="rounded-xl bg-cream-100 p-4 text-sm text-navy-500">Pendaftaran bootcamp ini sudah ditutup atau kuota penuh.</div>
                        @elseif (! auth()->check())
                            <p class="text-sm text-navy-500">Masuk sebagai member terverifikasi untuk mendaftar.</p>
                            <div class="mt-4 grid grid-cols-2 gap-2">
                                <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                                <a href="{{ route('register') }}" class="btn btn-accent">Daftar</a>
                            </div>
                        @elseif (! $member?->isActive())
                            <div class="rounded-xl bg-gold-50 p-4 text-sm text-navy-600">Pendaftaran bootcamp tersedia untuk member yang sudah diverifikasi.</div>
                            <a href="{{ route('member.dashboard') }}" class="btn btn-primary mt-4 w-full">Cek status keanggotaan</a>
                        @else
                            <form method="POST" action="{{ route('member.bootcamp.register', $bootcamp) }}" class="space-y-4">
                                @csrf
                                <x-field name="motivation" label="Motivasi mengikuti bootcamp" required>
                                    <textarea id="motivation" name="motivation" rows="4" required minlength="20" class="input" placeholder="Ceritakan usaha/ide Anda dan apa yang ingin dicapai…">{{ old('motivation') }}</textarea>
                                </x-field>
                                <button class="btn btn-accent w-full">Daftar Bootcamp <x-icon name="arrow-right" class="h-4 w-4" /></button>
                                <p class="text-center text-xs text-navy-400">Pendaftaran akan diseleksi tim Business Development.</p>
                            </form>
                        @endif
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
