@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <x-page-hero eyebrow="Arah Kelembagaan" title="Visi, misi, dan nilai bersama" description="Klaten Shelter 89 tumbuh dari semangat gotong royong warga Klaten — terbuka bagi kolaborasi, dikelola dengan integritas, dan berorientasi pada manfaat jangka panjang." />

    {{-- Visi & Misi --}}
    <section class="py-20">
        <div class="container-page space-y-10">
            <div class="relative overflow-hidden rounded-3xl bg-navy-900 p-10 md:p-14">
                <x-rings class="-right-48 -top-48 h-[560px] w-[560px] text-white" />
                <p class="relative text-sm font-bold uppercase tracking-[0.2em] text-gold-400">Visi</p>
                <p class="relative mt-4 max-w-4xl text-2xl font-extrabold leading-snug text-white md:text-3xl">
                    Menjadi pusat layanan, kolaborasi, dan pemberdayaan warga Klaten di Jakarta yang mandiri, produktif, dan berkelanjutan.
                </p>
            </div>

            <div>
                <p class="eyebrow">Misi</p>
                <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ([
                        ['home', 'Memberikan akses tempat singgah yang aman dan terjangkau.'],
                        ['link', 'Membangun jejaring sosial, profesional, dan usaha.'],
                        ['desk', 'Menyediakan fasilitas kerja, administrasi, dan kolaborasi.'],
                        ['bulb', 'Mendorong kewirausahaan, inovasi, dan peningkatan kapasitas.'],
                        ['shield', 'Menumbuhkan gotong royong, transparansi, dan keberlanjutan.'],
                    ] as [$icon, $text])
                        <div class="card card-body flex items-start gap-4">
                            <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-sage-50 text-sage-600"><x-icon :name="$icon" /></span>
                            <p class="pt-1 font-medium text-navy-700">{{ $text }}</p>
                        </div>
                    @endforeach
                    <div class="flex items-center justify-center rounded-2xl bg-gold-400 p-6 text-center">
                        <p class="text-lg font-extrabold leading-snug text-navy-950">Saling Membantu<br>Bertumbuh<br>Berkarya</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Penerima Manfaat --}}
    <section class="bg-white py-20">
        <div class="container-page">
            <p class="eyebrow">Penerima Manfaat</p>
            <h2 class="heading-lg mt-3">Siapa yang dilayani?</h2>
            <div class="mt-10 grid gap-6 md:grid-cols-2">
                @foreach ([
                    ['Warga Klaten di Jakarta', 'Pekerja, pencari kerja, pasien/pendamping, pelajar, dan keluarga yang membutuhkan tempat singgah.', 'accent-brick'],
                    ['UMKM & pelaku usaha', 'Usaha rintisan dan bisnis Klaten yang memerlukan alamat usaha, administrasi, ruang kerja, atau jejaring.', 'accent-gold'],
                    ['Profesional & komunitas', 'Alumni, organisasi, relawan, mentor, dan profesional yang ingin berbagi pengalaman.', 'accent-sage'],
                    ['Generasi muda & talenta', 'Peserta pelatihan, inovator, calon wirausaha, dan talenta yang ingin meningkatkan kompetensi.', 'accent-navy'],
                ] as [$title, $desc, $accent])
                    <div class="card-accent {{ $accent }}">
                        <h3 class="text-lg font-bold text-navy-900">{{ $title }}</h3>
                        <p class="mt-2 text-navy-400">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Tata Kelola --}}
    <section id="tata-kelola" class="py-20">
        <div class="container-page">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow">Tata Kelola</p>
                <h2 class="heading-lg mt-3">Struktur organisasi & pengelolaan</h2>
            </div>

            <div class="mx-auto mt-12 flex max-w-xl flex-col items-center">
                <div class="w-full rounded-2xl bg-navy-900 py-5 text-center text-lg font-extrabold tracking-wide text-white shadow-lift">PEMBINA</div>
                <div class="h-8 w-0.5 bg-navy-300"></div>
                <div class="w-full rounded-2xl bg-navy-100 py-5 text-center text-lg font-extrabold tracking-wide text-navy-900">EKSEKUTIF</div>
                <div class="h-8 w-0.5 bg-navy-300"></div>
            </div>

            <p class="text-center text-xs font-bold uppercase tracking-[0.2em] text-brick-500">Divisi Operasional</p>
            <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-5">
                @foreach ([
                    ['Rumah Singgah & Pelayanan Anggota', 'Operasional hunian, registrasi, layanan, keamanan.', 'accent-brick'],
                    ['Virtual Office & Coworking', 'Keanggotaan, alamat usaha, ruang kerja, fasilitas.', 'accent-gold'],
                    ['Business Development & Innovation', 'Bootcamp, mentoring, kemitraan usaha.', 'accent-sage'],
                    ['Keuangan, Fundraising & Partnership', 'Anggaran, pelaporan, donatur, sponsor, kemitraan.', 'accent-navy'],
                    ['Program Talenta Global', 'Dikelola sebagai program khusus dengan proposal dan tata kelola tersendiri.', 'accent-brick'],
                ] as [$title, $desc, $accent])
                    <div class="card-accent {{ $accent }} !p-5 !pt-6">
                        <h3 class="text-sm font-bold leading-snug text-navy-900">{{ $title }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-navy-400">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['id', 'Legalitas organisasi & lokasi', 'Badan hukum, peruntukan bangunan, keselamatan, sanitasi, kapasitas hunian.'],
                    ['document', 'Perizinan layanan', 'Ketentuan alamat virtual office, kegiatan usaha, pajak, dan penggalangan dana.'],
                    ['shield', 'Tata kelola & integritas', 'Rekening terpisah, bukti transaksi, persetujuan berlapis, pelaporan, konflik kepentingan.'],
                    ['lock', 'Perlindungan data & pengguna', 'Persetujuan data, keamanan penghuni, mekanisme keluhan, SOP darurat.'],
                ] as [$icon, $title, $desc])
                    <div class="rounded-2xl bg-white p-6 shadow-soft">
                        <x-icon :name="$icon" class="h-6 w-6 text-gold-600" />
                        <h3 class="mt-4 font-bold text-navy-900">{{ $title }}</h3>
                        <p class="mt-1.5 text-sm text-navy-400">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Roadmap --}}
    <section class="bg-white py-20">
        <div class="container-page">
            <p class="eyebrow">Implementasi</p>
            <h2 class="heading-lg mt-3">Roadmap pengembangan bertahap</h2>
            <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['0–3 Bulan', 'Fondasi', 'Bentuk hukum, tata kelola, kebutuhan anggota, lokasi, SOP, pendanaan, dan uji coba rumah singgah.', 'bg-brick-500'],
                    ['4–6 Bulan', 'Pengembangan layanan', 'Mulai virtual office, coworking, keanggotaan, kemitraan, dan sponsor.', 'bg-gold-400'],
                    ['7–12 Bulan', 'Program pemberdayaan', 'Bootcamp, mentoring, inkubasi, serta program khusus melalui proposal terpisah.', 'bg-sage-500'],
                    ['Tahun ke-2+', 'Keberlanjutan', 'Perkuat pendapatan layanan, jejaring alumni, dana sosial, dan perluasan bertahap.', 'bg-navy-700'],
                ] as [$period, $title, $desc, $tone])
                    <div class="rounded-2xl border border-navy-100 bg-cream-50 p-6">
                        <span class="inline-block rounded-full {{ $tone }} px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-white">{{ $period }}</span>
                        <h3 class="mt-5 text-lg font-bold text-navy-900">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-navy-400">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Dampak --}}
    <section class="py-20">
        <div class="container-page">
            <div class="grid gap-5 md:grid-cols-4">
                @foreach ([
                    [$impact['members'], 'Member aktif', 'text-brick-500'],
                    [$impact['shelter'], 'Penerima manfaat singgah', 'text-navy-900'],
                    [$impact['virtual_office'], 'Usaha virtual office aktif', 'text-sage-600'],
                    [$impact['bootcamp'], 'Peserta bootcamp', 'text-gold-600'],
                ] as [$value, $label, $color])
                    <div class="card card-body text-center">
                        <p class="text-4xl font-extrabold {{ $color }}">{{ number_format($value, 0, ',', '.') }}</p>
                        <p class="mt-2 text-sm text-navy-400">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
