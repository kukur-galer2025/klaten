<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'Klaten Shelter 89 — rumah bersama, pusat koneksi, dan pemberdayaan warga Klaten di Jakarta.')">
    <title>@yield('title', 'Beranda') · Klaten Shelter 89</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream-100">
    @php
        $navLinks = [
            ['route' => 'home', 'label' => 'Beranda', 'active' => 'home'],
            ['route' => 'about', 'label' => 'Tentang', 'active' => 'about'],
            ['route' => 'services', 'label' => 'Layanan', 'active' => 'services*', 'children' => true],
            ['route' => 'network', 'label' => 'Jejaring', 'active' => 'network*'],
            ['route' => 'donation', 'label' => 'Donasi', 'active' => 'donation'],
            ['route' => 'complaint.public', 'label' => 'Pengaduan', 'active' => 'complaint.*'],
            ['route' => 'contact', 'label' => 'Kontak', 'active' => 'contact'],
        ];
        $serviceLinks = [
            ['route' => 'services.shelter', 'label' => 'Rumah Singgah', 'desc' => 'Tempat singgah aman & terjangkau', 'icon' => 'home', 'tone' => 'bg-brick-50 text-brick-600'],
            ['route' => 'services.vo', 'label' => 'Virtual Office', 'desc' => 'Alamat usaha & administrasi', 'icon' => 'building', 'tone' => 'bg-gold-50 text-gold-700'],
            ['route' => 'services.coworking', 'label' => 'Coworking Space', 'desc' => 'Meja fleksibel & ruang rapat', 'icon' => 'desk', 'tone' => 'bg-sage-50 text-sage-600'],
            ['route' => 'services.bootcamp', 'label' => 'Business Bootcamp', 'desc' => 'Pelatihan, mentoring, inkubasi', 'icon' => 'academic', 'tone' => 'bg-navy-50 text-navy-700'],
        ];
        $dashboardUrl = auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard')) : null;
    @endphp

    {{-- Navbar --}}
    <header x-data="{ open: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 8"
            :class="scrolled ? 'bg-white/90 shadow-soft backdrop-blur-lg' : 'bg-cream-100/80 backdrop-blur'"
            class="sticky top-0 z-50 transition duration-300">
        <nav class="container-page flex h-[72px] items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <x-brand-mark class="h-10 w-10" />
                <div class="leading-tight">
                    <div class="text-[15px] font-extrabold tracking-tight text-navy-900">Klaten Shelter <span class="text-brick-500">89</span></div>
                    <div class="hidden text-[11px] font-medium text-navy-400 sm:block">Rumah Bersama · Pusat Koneksi</div>
                </div>
            </a>

            <div class="hidden items-center gap-1 xl:flex">
                @foreach ($navLinks as $link)
                    @if ($link['children'] ?? false)
                        <div class="relative" x-data="{ show: false }" @mouseenter="show = true" @mouseleave="show = false">
                            <a href="{{ route($link['route']) }}" class="flex items-center gap-1 rounded-lg px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs($link['active']) ? 'text-brick-600' : 'text-navy-600 hover:text-navy-900' }}">
                                {{ $link['label'] }}
                                <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                            </a>
                            <div x-show="show" x-cloak x-transition.origin.top class="absolute left-1/2 top-full w-[420px] -translate-x-1/2 pt-3">
                                <div class="grid grid-cols-2 gap-1 rounded-2xl border border-navy-100 bg-white p-2 shadow-lift">
                                    @foreach ($serviceLinks as $service)
                                        <a href="{{ route($service['route']) }}" class="flex items-start gap-3 rounded-xl p-3 transition hover:bg-cream-100">
                                            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg {{ $service['tone'] }}"><x-icon :name="$service['icon']" class="h-[18px] w-[18px]" /></span>
                                            <span>
                                                <span class="block text-sm font-bold text-navy-900">{{ $service['label'] }}</span>
                                                <span class="block text-xs text-navy-400">{{ $service['desc'] }}</span>
                                            </span>
                                        </a>
                                    @endforeach
                                    <a href="{{ route('services') }}#talenta-global" class="col-span-2 flex items-center justify-between rounded-xl bg-navy-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-navy-800">
                                        <span class="flex items-center gap-2"><x-icon name="globe" class="h-4 w-4 text-gold-400" /> Program Talenta Global</span>
                                        <x-icon name="arrow-right" class="h-4 w-4" />
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route($link['route']) }}" class="rounded-lg px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs($link['active']) ? 'text-brick-600' : 'text-navy-600 hover:text-navy-900' }}">{{ $link['label'] }}</a>
                    @endif
                @endforeach
            </div>

            <div class="hidden items-center gap-2 xl:flex">
                @auth
                    <a href="{{ $dashboardUrl }}" class="btn btn-primary">
                        <x-icon name="user" class="h-4 w-4" /> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-accent">Daftar Member</a>
                @endauth
            </div>

            <button @click="open = !open" class="rounded-xl p-2 text-navy-700 hover:bg-white xl:hidden" aria-label="Buka menu">
                <x-icon x-show="!open" name="menu" class="h-6 w-6" />
                <x-icon x-show="open" x-cloak name="x" class="h-6 w-6" />
            </button>
        </nav>

        <div x-show="open" x-cloak x-transition class="border-t border-navy-100 bg-white xl:hidden">
            <div class="container-page space-y-1 py-4">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}" class="block rounded-xl px-4 py-2.5 text-sm font-semibold {{ request()->routeIs($link['active']) ? 'bg-cream-100 text-brick-600' : 'text-navy-700' }}">{{ $link['label'] }}</a>
                @endforeach
                <div class="grid grid-cols-2 gap-2 pt-2">
                    @foreach ($serviceLinks as $service)
                        <a href="{{ route($service['route']) }}" class="flex items-center gap-2 rounded-xl border border-navy-100 px-3 py-2.5 text-xs font-semibold text-navy-700">
                            <x-icon :name="$service['icon']" class="h-4 w-4" /> {{ $service['label'] }}
                        </a>
                    @endforeach
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    @auth
                        <a href="{{ $dashboardUrl }}" class="btn btn-primary col-span-2">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-accent">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <x-flash />

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="relative overflow-hidden bg-navy-900 text-navy-200">
        <x-rings class="-right-40 -top-40 h-[600px] w-[600px] text-white" />
        <div class="container-page relative pb-10 pt-16">
            <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <div class="flex items-center gap-3">
                        <x-brand-mark class="h-12 w-12" />
                        <div>
                            <div class="text-lg font-extrabold text-white">Klaten Shelter <span class="text-gold-400">89</span></div>
                            <div class="text-xs text-navy-300">Rumah Bersama · Pusat Koneksi · Pemberdayaan</div>
                        </div>
                    </div>
                    <p class="mt-5 max-w-sm text-sm leading-relaxed text-navy-300">
                        Dari Klaten untuk Indonesia. Ruang singgah, ruang kerja, ruang kolaborasi, dan ruang tumbuh bagi warga Klaten di Jakarta.
                    </p>
                    <p class="mt-6 text-xs font-bold uppercase tracking-[0.2em] text-gold-400">Saling Membantu · Bertumbuh · Berkarya</p>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="text-sm font-bold text-white">Layanan</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        @foreach ($serviceLinks as $service)
                            <li><a href="{{ route($service['route']) }}" class="transition hover:text-gold-300">{{ $service['label'] }}</a></li>
                        @endforeach
                        <li><a href="{{ route('services') }}#talenta-global" class="transition hover:text-gold-300">Talenta Global</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="text-sm font-bold text-white">Organisasi</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('about') }}" class="transition hover:text-gold-300">Visi & Misi</a></li>
                        <li><a href="{{ route('about') }}#tata-kelola" class="transition hover:text-gold-300">Tata Kelola</a></li>
                        <li><a href="{{ route('network') }}" class="transition hover:text-gold-300">Mentor, Relawan & Mitra</a></li>
                        <li><a href="{{ route('donation') }}" class="transition hover:text-gold-300">Donasi & Transparansi</a></li>
                        <li><a href="{{ route('complaint.public') }}" class="transition hover:text-gold-300">Pengaduan</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-4">
                    <h3 class="text-sm font-bold text-white">Hubungi Kami</h3>
                    <ul class="mt-4 space-y-3 text-sm">
                        <li class="flex items-start gap-3"><x-icon name="map-pin" class="mt-0.5 h-4 w-4 flex-shrink-0 text-gold-400" />{{ config('shelter.contact.address') }}</li>
                        <li class="flex items-start gap-3"><x-icon name="mail" class="mt-0.5 h-4 w-4 flex-shrink-0 text-gold-400" /><a href="mailto:{{ config('shelter.contact.email') }}" class="hover:text-gold-300">{{ config('shelter.contact.email') }}</a></li>
                        @if (config('shelter.contact.phone'))
                            <li class="flex items-start gap-3"><x-icon name="phone" class="mt-0.5 h-4 w-4 flex-shrink-0 text-gold-400" />{{ config('shelter.contact.phone') }}</li>
                        @endif
                        <li class="flex items-start gap-3"><x-icon name="clock" class="mt-0.5 h-4 w-4 flex-shrink-0 text-gold-400" />{{ config('shelter.contact.office_hours') }}</li>
                    </ul>
                </div>
            </div>

            <div class="mt-14 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-navy-400 md:flex-row">
                <p>© {{ date('Y') }} Klaten Shelter 89. Dikelola dengan semangat gotong royong.</p>
                <p>Dari Klaten untuk Indonesia</p>
            </div>
        </div>
    </footer>
</body>
</html>
