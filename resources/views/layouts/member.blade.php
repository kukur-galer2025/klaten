<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Member Klaten Shelter 89</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream-100">
    @php
        $user = auth()->user();
        $member = $user->member;
        $tabs = [
            ['route' => 'member.dashboard', 'active' => 'member.dashboard', 'label' => 'Beranda', 'icon' => 'home'],
            ['route' => 'member.bookings.index', 'active' => 'member.bookings.*', 'label' => 'Rumah Singgah', 'icon' => 'calendar'],
            ['route' => 'member.virtual-offices.index', 'active' => 'member.virtual-offices.*', 'label' => 'Virtual Office', 'icon' => 'building'],
            ['route' => 'member.coworking.index', 'active' => 'member.coworking.*', 'label' => 'Coworking', 'icon' => 'desk'],
            ['route' => 'member.bootcamp.index', 'active' => 'member.bootcamp.*', 'label' => 'Bootcamp', 'icon' => 'academic'],
            ['route' => 'member.network.index', 'active' => 'member.network.*', 'label' => 'Jejaring', 'icon' => 'link'],
            ['route' => 'member.complaints.index', 'active' => 'member.complaints.*', 'label' => 'Pengaduan', 'icon' => 'chat'],
            ['route' => 'member.profile.edit', 'active' => 'member.profile.*', 'label' => 'Keanggotaan', 'icon' => 'id'],
        ];
    @endphp

    <header class="relative overflow-hidden bg-navy-900">
        <div class="bg-grid absolute inset-0"></div>
        <div class="container-page relative">
            <div class="flex h-16 items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <x-brand-mark class="h-9 w-9" />
                    <span class="text-sm font-extrabold tracking-tight text-white">Klaten Shelter <span class="text-gold-400">89</span></span>
                </a>

                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" @click.outside="open = false" class="flex items-center gap-3 rounded-full py-1 pl-1 pr-3 text-left transition hover:bg-white/10">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gold-400 text-xs font-extrabold text-navy-950">{{ $user->initials() }}</span>
                        <span class="hidden sm:block">
                            <span class="block text-sm font-semibold text-white">{{ $user->name }}</span>
                            <span class="block text-[11px] text-navy-300">{{ $member ? $member->memberNumber() : 'Belum terdaftar' }}</span>
                        </span>
                        <x-icon name="chevron-down" class="h-4 w-4 text-navy-300" />
                    </button>
                    <div x-show="open" x-cloak x-transition.origin.top.right class="absolute right-0 z-50 mt-2 w-56 rounded-2xl border border-navy-100 bg-white p-2 shadow-lift">
                        <a href="{{ route('member.profile.edit') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-navy-700 hover:bg-cream-100"><x-icon name="id" class="h-4 w-4" /> Data Keanggotaan</a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-navy-700 hover:bg-cream-100"><x-icon name="key" class="h-4 w-4" /> Akun & Kata Sandi</a>
                        <a href="{{ route('home') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-navy-700 hover:bg-cream-100"><x-icon name="globe" class="h-4 w-4" /> Ke Website</a>
                        <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-navy-100 pt-1">
                            @csrf
                            <button class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-brick-600 hover:bg-brick-50"><x-icon name="logout" class="h-4 w-4" /> Keluar</button>
                        </form>
                    </div>
                </div>
            </div>

            <nav class="-mb-px flex gap-6 overflow-x-auto" aria-label="Menu member">
                @foreach ($tabs as $tab)
                    <a href="{{ route($tab['route']) }}" class="member-tab {{ request()->routeIs($tab['active']) ? 'active' : '' }}">
                        <x-icon :name="$tab['icon']" class="h-4 w-4" />
                        {{ $tab['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </header>

    <x-flash />

    <div class="container-page py-8">
        @if (! $member)
            <div class="mb-6 flex flex-col gap-4 rounded-2xl border border-gold-200 bg-gold-50 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <x-icon name="id" class="mt-0.5 h-5 w-5 flex-shrink-0 text-gold-700" />
                    <div>
                        <p class="font-bold text-navy-900">Lengkapi data keanggotaan Anda</p>
                        <p class="text-sm text-navy-500">Data diri diperlukan untuk verifikasi sebelum memakai layanan Klaten Shelter 89.</p>
                    </div>
                </div>
                <a href="{{ route('member.profile.edit') }}" class="btn btn-primary">Lengkapi Sekarang</a>
            </div>
        @elseif ($member->status === 'pending')
            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-gold-200 bg-gold-50 p-5">
                <x-icon name="clock" class="mt-0.5 h-5 w-5 flex-shrink-0 text-gold-700" />
                <div>
                    <p class="font-bold text-navy-900">Keanggotaan sedang diverifikasi</p>
                    <p class="text-sm text-navy-500">Pengurus sedang memeriksa data Anda. Anda tetap dapat melihat layanan; pemesanan dibuka setelah verifikasi.</p>
                </div>
            </div>
        @elseif ($member->status === 'rejected')
            <div class="mb-6 flex flex-col gap-4 rounded-2xl border border-brick-200 bg-brick-50 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <x-icon name="alert" class="mt-0.5 h-5 w-5 flex-shrink-0 text-brick-600" />
                    <div>
                        <p class="font-bold text-navy-900">Verifikasi keanggotaan belum berhasil</p>
                        <p class="text-sm text-navy-500">{{ $member->notes ?: 'Silakan periksa kembali data Anda.' }}</p>
                    </div>
                </div>
                <a href="{{ route('member.profile.edit') }}" class="btn btn-accent">Perbaiki Data</a>
            </div>
        @elseif ($member->status === 'inactive')
            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-navy-200 bg-white p-5">
                <x-icon name="lock" class="mt-0.5 h-5 w-5 flex-shrink-0 text-navy-500" />
                <p class="text-sm text-navy-600">Keanggotaan Anda sedang nonaktif. Hubungi pengurus untuk mengaktifkan kembali.</p>
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="container-page pb-10 pt-4 text-center text-xs text-navy-300">
        Klaten Shelter 89 · Saling Membantu · Bertumbuh · Berkarya
    </footer>
</body>
</html>
