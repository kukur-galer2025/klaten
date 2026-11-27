@extends('layouts.app')

@section('title', 'Virtual Office')

@section('content')
    <x-page-hero eyebrow="Pilar 02 · Virtual Office" title="Alamat usaha resmi untuk bisnis Klaten di Jakarta" description="Tampil profesional tanpa biaya sewa kantor. Cocok untuk UMKM, usaha rintisan, dan profesional yang membangun jejaring di ibu kota." />

    <section class="py-20">
        <div class="container-page">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow">Paket Layanan</p>
                <h2 class="heading-lg mt-3">Pilih paket yang sesuai</h2>
                <p class="lead mt-3">Biaya per bulan. Durasi 1, 3, 6, atau 12 bulan.</p>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-3">
                @foreach ($plans as $key => $plan)
                    @php $featured = $key === 'standard'; @endphp
                    <div class="relative flex flex-col rounded-3xl p-8 {{ $featured ? 'bg-navy-900 text-white shadow-lift lg:-translate-y-4' : 'card' }}">
                        @if ($featured)
                            <span class="absolute -top-3 left-8 rounded-full bg-gold-400 px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-navy-950">Paling diminati</span>
                        @endif
                        <h3 class="text-lg font-extrabold {{ $featured ? 'text-gold-400' : 'text-navy-900' }}">{{ $plan['label'] }}</h3>
                        <p class="mt-1 text-sm {{ $featured ? 'text-navy-300' : 'text-navy-400' }}">{{ $plan['tagline'] }}</p>
                        <p class="mt-6 text-4xl font-extrabold tracking-tight">@rupiah($plan['monthly_fee'])<span class="text-base font-medium {{ $featured ? 'text-navy-300' : 'text-navy-400' }}">/bulan</span></p>
                        <ul class="mt-6 flex-1 space-y-3 text-sm">
                            @foreach ($plan['services'] as $service)
                                <li class="flex items-start gap-3"><x-icon name="check-circle" class="mt-0.5 h-5 w-5 flex-shrink-0 {{ $featured ? 'text-gold-400' : 'text-sage-500' }}" />{{ $service }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ auth()->check() ? route('member.virtual-offices.create', ['plan' => $key]) : route('register') }}" class="btn mt-8 w-full {{ $featured ? 'btn-gold' : 'btn-primary' }}">Ajukan {{ $plan['label'] }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-20">
        <div class="container-page grid gap-6 md:grid-cols-3">
            @foreach ([['document', 'Dokumen jelas', 'Sertakan NIB dan NPWP bila ada. Kami membantu UMKM yang baru memulai proses legalitas.'], ['mail', 'Surat terkelola', 'Surat & paket diterima petugas, dicatat, dan Anda mendapat notifikasi.'], ['link', 'Terhubung komunitas', 'Akses jejaring pelaku usaha, mentor, dan mitra Klaten Shelter 89.']] as [$icon, $title, $desc])
                <div class="rounded-2xl bg-cream-100 p-7">
                    <x-icon :name="$icon" class="h-7 w-7 text-gold-600" />
                    <h3 class="mt-4 font-bold text-navy-900">{{ $title }}</h3>
                    <p class="mt-2 text-sm text-navy-400">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
        <p class="container-page mt-8 text-center text-xs text-navy-400">Penggunaan alamat mengikuti ketentuan perizinan usaha dan peruntukan lokasi yang berlaku.</p>
    </section>
@endsection
