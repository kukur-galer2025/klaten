@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    @php $contact = config('shelter.contact'); @endphp

    <x-page-hero eyebrow="Ruang Kolaborasi" title="Mari terhubung" description="Warga Klaten, diaspora, profesional, dan dunia usaha — kami terbuka untuk kolaborasi, kemitraan, mentoring, dan sponsor." />

    <section class="py-16">
        <div class="container-page grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach (array_filter([
                ['map-pin', 'Alamat', $contact['address'], null],
                ['mail', 'Email', $contact['email'], 'mailto:'.$contact['email']],
                $contact['whatsapp'] ? ['phone', 'WhatsApp', $contact['whatsapp'], 'https://wa.me/'.preg_replace('/\D/', '', $contact['whatsapp'])] : ($contact['phone'] ? ['phone', 'Telepon', $contact['phone'], 'tel:'.$contact['phone']] : null),
                ['clock', 'Jam layanan', $contact['office_hours'], null],
            ]) as [$icon, $label, $value, $href])
                <div class="card card-body">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gold-50 text-gold-700"><x-icon :name="$icon" /></span>
                    <p class="mt-4 text-xs font-bold uppercase tracking-wider text-navy-300">{{ $label }}</p>
                    @if ($href)
                        <a href="{{ $href }}" class="mt-1 block font-semibold text-navy-900 hover:text-brick-600">{{ $value }}</a>
                    @else
                        <p class="mt-1 font-semibold text-navy-900">{{ $value }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <section class="pb-20">
        <div class="container-page grid gap-6 lg:grid-cols-3">
            @foreach ([
                ['bulb', 'Mentor', 'Bagikan keahlian Anda lewat kelas bootcamp dan sesi mentoring untuk pelaku usaha Klaten.', 'accent-sage', 'mentor'],
                ['heart', 'Relawan', 'Sumbangkan waktu untuk pendampingan penghuni rumah singgah dan kegiatan komunitas.', 'accent-brick', 'relawan'],
                ['briefcase', 'Mitra & sponsor', 'Sponsor kamar, CSR, dan kemitraan usaha untuk memperkuat dana sosial dan program pemberdayaan.', 'accent-gold', 'mitra'],
            ] as [$icon, $title, $desc, $accent, $type])
                <div class="card-accent {{ $accent }}">
                    <x-icon :name="$icon" class="h-7 w-7 text-navy-300" />
                    <h3 class="mt-4 text-lg font-bold text-navy-900">{{ $title }}</h3>
                    <p class="mt-2 text-navy-400">{{ $desc }}</p>
                    <a href="{{ route('network', ['sebagai' => $type]) }}#gabung" class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-brick-600">Daftar sekarang <x-icon name="arrow-right" class="h-4 w-4" /></a>
                </div>
            @endforeach
        </div>
    </section>
@endsection
