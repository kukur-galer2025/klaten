@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $targets = config('shelter.targets');
        $pillars = [
            ['no' => '01', 'title' => 'Rumah Singgah', 'desc' => 'Akomodasi sementara untuk kebutuhan kerja, kesehatan, pendidikan, dan kegiatan sosial.', 'route' => route('services.shelter'), 'icon' => 'home', 'tone' => 'bg-brick-500'],
            ['no' => '02', 'title' => 'Virtual Office', 'desc' => 'Alamat usaha dan dukungan administrasi bagi UMKM, profesional, dan pelaku usaha.', 'route' => route('services.vo'), 'icon' => 'building', 'tone' => 'bg-gold-400'],
            ['no' => '03', 'title' => 'Coworking Space', 'desc' => 'Ruang kerja bersama, meja fleksibel, ruang rapat, internet, dan fasilitas pendukung.', 'route' => route('services.coworking'), 'icon' => 'desk', 'tone' => 'bg-sage-500'],
            ['no' => '04', 'title' => 'Business Bootcamp', 'desc' => 'Pelatihan praktis, mentoring, inkubasi ide, dan pengembangan UMKM.', 'route' => route('services.bootcamp'), 'icon' => 'academic', 'tone' => 'bg-navy-700'],
            ['no' => '05', 'title' => 'Program Talenta Global', 'desc' => 'Fasilitasi pengembangan talenta dan akses peluang internasional melalui program khusus.', 'route' => route('services').'#talenta-global', 'icon' => 'globe', 'tone' => 'bg-brick-500'],
        ];
        $journey = [
            ['title' => 'Datang', 'desc' => 'Registrasi dan verifikasi kebutuhan.', 'tone' => 'bg-brick-500'],
            ['title' => 'Menggunakan', 'desc' => 'Mengakses layanan singgah, ruang kerja, atau administrasi.', 'tone' => 'bg-gold-400'],
            ['title' => 'Terhubung', 'desc' => 'Bertemu komunitas, mentor, mitra, dan peluang.', 'tone' => 'bg-sage-500'],
            ['title' => 'Berkembang', 'desc' => 'Mengikuti pelatihan, membangun usaha, meningkatkan kapasitas.', 'tone' => 'bg-navy-700'],
            ['title' => 'Berkontribusi', 'desc' => 'Berbagi waktu, pengetahuan, jejaring, atau dukungan sukarela.', 'tone' => 'bg-brick-500'],
        ];
    @endphp

    {{-- Hero --}}
    <section class="bg-hero relative overflow-hidden">
        <x-rings class="-right-32 top-1/2 h-[820px] w-[820px] -translate-y-1/2 text-white" />
        <div class="container-page relative grid items-center gap-14 py-20 lg:grid-cols-12 lg:py-28">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 rounded-full bg-brick-500 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-white">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-gold-300"></span>
                    Rumah warga Klaten di Jakarta
                </span>
                <h1 class="mt-6 text-5xl font-extrabold leading-[1.05] tracking-tight text-white md:text-6xl lg:text-7xl">
                    Klaten<br><span class="text-gold-400">Shelter 89</span>
                </h1>
                <p class="mt-6 text-xl font-bold text-white">Rumah Bersama · Pusat Koneksi · Pemberdayaan</p>
                <p class="mt-4 max-w-xl text-lg leading-relaxed text-navy-200">
                    Dari Klaten untuk Indonesia. Membangun ruang singgah, ruang kerja, ruang kolaborasi, dan ruang tumbuh bagi warga Klaten di Jakarta.
                </p>
                <div class="mt-9 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard') }}" class="btn btn-gold btn-lg">Buka Dashboard <x-icon name="arrow-right" class="h-4 w-4" /></a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-gold btn-lg">Gabung Jadi Member <x-icon name="arrow-right" class="h-4 w-4" /></a>
                    @endauth
                    <a href="{{ route('services') }}" class="btn btn-glass btn-lg">Jelajahi Layanan</a>
                </div>
                <div class="mt-12 flex items-center gap-4">
                    <div class="h-0.5 w-16 bg-gold-400"></div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-gold-400">Saling Membantu · Bertumbuh · Berkarya</p>
                </div>
            </div>

            <div class="relative hidden lg:col-span-5 lg:block">
                <div class="relative mx-auto aspect-square w-full max-w-md">
                    <div class="absolute inset-[8%] rounded-full bg-brick-500 shadow-[0_40px_80px_-20px_rgba(188,78,78,0.6)]"></div>
                    <div class="absolute inset-[30%] rounded-full bg-gold-400"></div>
                    <svg class="absolute inset-[36%]" viewBox="0 0 100 100" aria-hidden="true">
                        <path d="M12 52 50 16l38 36" fill="none" stroke="#fff" stroke-width="11" stroke-linecap="square" />
                        <rect x="27" y="46" width="46" height="40" fill="#fff" />
                        <rect x="44" y="60" width="12" height="26" fill="#182B44" />
                    </svg>

                    <div class="absolute -left-6 top-10 rounded-2xl border border-white/15 bg-navy-900/70 px-5 py-4 text-white shadow-lift backdrop-blur">
                        <p class="text-2xl font-extrabold">{{ number_format($impact['members'], 0, ',', '.') }}</p>
                        <p class="text-xs text-navy-300">Member aktif</p>
                    </div>
                    <div class="absolute -right-2 bottom-12 rounded-2xl border border-white/15 bg-navy-900/70 px-5 py-4 text-white shadow-lift backdrop-blur">
                        <p class="text-2xl font-extrabold">{{ number_format($impact['shelter'], 0, ',', '.') }}</p>
                        <p class="text-xs text-navy-300">Penerima manfaat singgah</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Gagasan Utama --}}
    <section class="py-20 lg:py-24">
        <div class="container-page">
            <div class="max-w-3xl">
                <p class="eyebrow">Gagasan Utama</p>
                <h2 class="heading-lg mt-3">Bukan sekadar tempat singgah</h2>
                <p class="lead mt-4">Klaten Shelter 89 adalah pusat layanan dan pemberdayaan bagi warga Klaten yang berada, berkegiatan, atau membangun jejaring di Jakarta.</p>
            </div>
            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['Rumah Bersama', 'Tempat singgah yang aman, terjangkau, dan manusiawi.', 'accent-brick', 'home'],
                    ['Pusat Koneksi', 'Mempertemukan warga, profesional, komunitas, dan pelaku usaha.', 'accent-gold', 'link'],
                    ['Tempat Bertumbuh', 'Mendorong keterampilan, usaha, inovasi, dan kemandirian.', 'accent-sage', 'trending'],
                ] as [$title, $desc, $accent, $icon])
                    <div class="card-accent {{ $accent }} group transition duration-300 hover:-translate-y-1 hover:shadow-lift">
                        <x-icon :name="$icon" class="h-7 w-7 text-navy-300 transition group-hover:text-navy-900" />
                        <h3 class="mt-5 text-lg font-extrabold uppercase tracking-wide text-navy-900">{{ $title }}</h3>
                        <p class="mt-2 text-navy-400">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Lima pilar --}}
    <section class="bg-white py-20 lg:py-24">
        <div class="container-page">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div class="max-w-2xl">
                    <p class="eyebrow">Model Layanan</p>
                    <h2 class="heading-lg mt-3">Lima pilar layanan Klaten Shelter 89</h2>
                </div>
                <a href="{{ route('services') }}" class="btn btn-outline">Lihat semua layanan <x-icon name="arrow-right" class="h-4 w-4" /></a>
            </div>

            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($pillars as $pillar)
                    <a href="{{ $pillar['route'] }}" class="group relative overflow-hidden rounded-2xl border border-navy-100 bg-cream-50 p-6 transition duration-300 hover:-translate-y-1 hover:border-transparent hover:bg-white hover:shadow-lift {{ $loop->last ? 'sm:col-span-2 lg:col-span-1' : '' }}">
                        <div class="flex items-center gap-4">
                            <span class="flex h-12 w-12 items-center justify-center rounded-full {{ $pillar['tone'] }} text-sm font-extrabold text-white">{{ $pillar['no'] }}</span>
                            <h3 class="text-lg font-bold text-navy-900">{{ $pillar['title'] }}</h3>
                        </div>
                        <p class="mt-4 text-sm leading-relaxed text-navy-400">{{ $pillar['desc'] }}</p>
                        <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-brick-600">
                            Selengkapnya <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                        </span>
                        <x-icon :name="$pillar['icon']" class="absolute -bottom-4 -right-4 h-24 w-24 text-navy-900/[0.04] transition group-hover:text-navy-900/[0.07]" />
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Kamar --}}
    @if ($rooms->isNotEmpty())
        <section class="py-20 lg:py-24">
            <div class="container-page">
                <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                    <div>
                        <p class="eyebrow">Rumah Singgah</p>
                        <h2 class="heading-lg mt-3">Kamar siap menyambut Anda</h2>
                    </div>
                    <a href="{{ route('services.shelter') }}" class="btn btn-outline">Semua kamar <x-icon name="arrow-right" class="h-4 w-4" /></a>
                </div>
                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    @foreach ($rooms as $room)
                        @include('landing.partials.room-card', ['room' => $room])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Perjalanan anggota --}}
    <section class="bg-hero relative overflow-hidden py-20 lg:py-24">
        <x-rings class="-left-60 -top-60 h-[700px] w-[700px] text-white" />
        <div class="container-page relative">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow !text-gold-400">Pengalaman Anggota</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-white md:text-4xl">Dari datang hingga berkontribusi</h2>
            </div>
            <div class="mt-14 grid gap-4 md:grid-cols-5">
                @foreach ($journey as $step)
                    <div class="relative rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full {{ $step['tone'] }} text-base font-extrabold text-white">{{ $loop->iteration }}</span>
                        <h3 class="mt-5 text-sm font-extrabold uppercase tracking-wider text-white">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-navy-300">{{ $step['desc'] }}</p>
                        @unless ($loop->last)
                            <x-icon name="arrow-right" class="absolute -right-3.5 top-9 z-10 hidden h-5 w-5 text-gold-400 md:block" />
                        @endunless
                    </div>
                @endforeach
            </div>
            <p class="mx-auto mt-10 max-w-xl text-center text-lg font-semibold text-gold-300">“Manfaat yang diterima hari ini dapat menjadi kontribusi sukarela untuk generasi berikutnya.”</p>
        </div>
    </section>

    {{-- Bootcamp --}}
    @if ($bootcamps->isNotEmpty())
        <section class="py-20 lg:py-24">
            <div class="container-page">
                <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                    <div>
                        <p class="eyebrow">Business Bootcamp</p>
                        <h2 class="heading-lg mt-3">Belajar & bertumbuh bersama</h2>
                    </div>
                    <a href="{{ route('services.bootcamp') }}" class="btn btn-outline">Semua bootcamp <x-icon name="arrow-right" class="h-4 w-4" /></a>
                </div>
                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    @foreach ($bootcamps as $bootcamp)
                        @include('landing.partials.bootcamp-card', ['bootcamp' => $bootcamp])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Target & transparansi --}}
    <section class="bg-white py-20 lg:py-24">
        <div class="container-page grid gap-12 lg:grid-cols-2">
            <div>
                <p class="eyebrow">Target Pengembangan</p>
                <h2 class="heading-lg mt-3">Ukuran keberhasilan & dampak</h2>
                <p class="lead mt-4">Target aspirasional 5 tahun — dicapai bertahap, dievaluasi, dan disesuaikan dengan kapasitas nyata.</p>
                <div class="mt-8 space-y-5">
                    @foreach ([
                        ['Penerima manfaat rumah singgah', $impact['shelter'], $targets['shelter_beneficiaries'], 'bg-brick-500'],
                        ['Usaha pengguna virtual office', $impact['virtual_office'], $targets['virtual_office_businesses'], 'bg-gold-400'],
                        ['Peserta bootcamp', $impact['bootcamp'], $targets['bootcamp_participants'], 'bg-sage-500'],
                    ] as [$label, $value, $target, $bar])
                        <div>
                            <div class="flex items-baseline justify-between text-sm">
                                <span class="font-semibold text-navy-700">{{ $label }}</span>
                                <span class="text-navy-400"><span class="font-extrabold text-navy-900">{{ number_format($value, 0, ',', '.') }}</span> / {{ number_format($target, 0, ',', '.') }}</span>
                            </div>
                            <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-cream-200">
                                <div class="h-full rounded-full {{ $bar }}" style="width: {{ max(2, min(100, $value / max(1, $target) * 100)) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-3xl bg-cream-100 p-8">
                <p class="eyebrow">Transparansi Dana</p>
                <h3 class="mt-3 text-2xl font-extrabold text-navy-900">Dana sosial & program dicatat terpisah</h3>
                <p class="mt-3 text-sm text-navy-400">Setiap donasi yang terverifikasi masuk ke buku kas sesuai peruntukannya — tidak dicampur dengan pendapatan layanan.</p>
                <div class="mt-6 space-y-3">
                    @foreach (\App\Models\Donation::FUND_CATEGORIES as $key => $label)
                        <div class="flex items-center justify-between rounded-2xl bg-white px-5 py-4 shadow-soft">
                            <span class="text-sm font-semibold text-navy-700">{{ \App\Models\FinancialRecord::FUND_CATEGORIES[$key] }}</span>
                            <span class="text-lg font-extrabold text-navy-900">@rupiah($fundTotals[$key] ?? 0)</span>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('donation') }}" class="btn btn-accent mt-6 w-full"><x-icon name="heart" class="h-4 w-4" /> Dukung Klaten Shelter 89</a>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-20">
        <div class="container-page">
            <div class="relative overflow-hidden rounded-3xl bg-brick-500 px-8 py-14 text-center md:px-16">
                <x-rings class="-right-40 -top-40 h-[500px] w-[500px] text-white" />
                <p class="relative text-xs font-bold uppercase tracking-[0.2em] text-gold-200">Ruang Kolaborasi</p>
                <h2 class="relative mt-3 text-3xl font-extrabold tracking-tight text-white md:text-4xl">Rumah bersama. Masa depan bersama.</h2>
                <p class="relative mx-auto mt-4 max-w-2xl text-brick-100">Warga Klaten · Diaspora · Profesional · Dunia Usaha — mari membangun pusat layanan yang tumbuh dari semangat gotong royong.</p>
                <div class="relative mt-8 flex flex-wrap justify-center gap-3">
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-lg bg-white text-brick-600 hover:bg-cream-100">Daftar Member</a>
                    @endguest
                    <a href="{{ route('network') }}" class="btn btn-glass btn-lg">Jadi Mentor, Relawan & Mitra</a>
                </div>
            </div>
        </div>
    </section>
@endsection
