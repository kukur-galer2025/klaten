<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Admin Klaten Shelter 89</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream-100" x-data="{ mobileOpen: false }">
    @php
        $user = auth()->user();
        $menu = [
            ['group' => 'Utama', 'items' => [
                ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'chart', 'division' => null],
            ]],
            ['group' => 'Rumah Singgah & Anggota', 'items' => [
                ['route' => 'admin.members.index', 'active' => 'admin.members.*', 'label' => 'Member', 'icon' => 'users', 'division' => 'singgah', 'badge' => fn () => \App\Models\Member::where('status', 'pending')->count()],
                ['route' => 'admin.rooms.index', 'active' => 'admin.rooms.*', 'label' => 'Kamar', 'icon' => 'home', 'division' => 'singgah'],
                ['route' => 'admin.bookings.index', 'active' => 'admin.bookings.*', 'label' => 'Booking', 'icon' => 'calendar', 'division' => 'singgah', 'badge' => fn () => \App\Models\Booking::where('status', 'pending')->count()],
            ]],
            ['group' => 'Layanan Produktif', 'items' => [
                ['route' => 'admin.virtual-offices.index', 'active' => 'admin.virtual-offices.*', 'label' => 'Virtual Office', 'icon' => 'building', 'division' => 'produktif', 'badge' => fn () => \App\Models\VirtualOffice::where('status', 'pending')->count()],
                ['route' => 'admin.coworking.index', 'active' => 'admin.coworking.*', 'label' => 'Coworking', 'icon' => 'desk', 'division' => 'produktif', 'badge' => fn () => \App\Models\CoworkingReservation::where('status', 'pending')->count()],
                ['route' => 'admin.bootcamps.index', 'active' => 'admin.bootcamps.*', 'label' => 'Bootcamp', 'icon' => 'academic', 'division' => 'bootcamp', 'badge' => fn () => \App\Models\BootcampRegistration::where('status', 'pending')->count()],
            ]],
            ['group' => 'Jejaring & Kemitraan', 'items' => [
                ['route' => 'admin.network.index', 'active' => 'admin.network.*', 'label' => 'Mentor, Relawan & Mitra', 'icon' => 'link', 'division' => 'jejaring', 'badge' => fn () => \App\Models\NetworkProfile::where('status', 'pending')->count()],
                ['route' => 'admin.mentoring.index', 'active' => 'admin.mentoring.*', 'label' => 'Sesi Mentoring', 'icon' => 'bulb', 'division' => 'bootcamp', 'badge' => fn () => \App\Models\MentoringSession::where('status', 'requested')->count()],
            ]],
            ['group' => 'Keuangan', 'items' => [
                ['route' => 'admin.donations.index', 'active' => 'admin.donations.*', 'label' => 'Donasi & Sponsor', 'icon' => 'heart', 'division' => 'pengawasan', 'badge' => fn () => \App\Models\Donation::where('status', 'pending')->count()],
                ['route' => 'admin.financial.index', 'active' => ['admin.financial.index', 'admin.financial.show', 'admin.financial.create', 'admin.financial.edit'], 'label' => 'Buku Kas', 'icon' => 'cash', 'division' => 'pengawasan', 'badge' => fn () => \App\Models\FinancialRecord::where('status', 'pending')->count()],
                ['route' => 'admin.financial.report', 'active' => 'admin.financial.report', 'label' => 'Laporan', 'icon' => 'document', 'division' => 'pengawasan'],
            ]],
            ['group' => 'Pelayanan', 'items' => [
                ['route' => 'admin.complaints.index', 'active' => 'admin.complaints.*', 'label' => 'Pengaduan', 'icon' => 'chat', 'division' => 'pelayanan', 'badge' => fn () => \App\Models\Complaint::where('status', 'open')->count()],
            ]],
            ['group' => 'Sistem', 'items' => [
                ['route' => 'admin.users', 'active' => 'admin.users*', 'label' => 'Pengguna & Role', 'icon' => 'cog', 'division' => 'super_admin'],
            ]],
        ];

        $canSee = fn (?string $division): bool => match ($division) {
            null => true,
            'super_admin' => $user->hasRole('super_admin'),
            default => $user->canAccess($division),
        };
    @endphp

    {{-- Mobile overlay --}}
    <div x-show="mobileOpen" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-navy-950/60 backdrop-blur-sm lg:hidden" @click="mobileOpen = false"></div>

    {{-- Sidebar --}}
    <aside :class="mobileOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col overflow-hidden bg-navy-900 transition-transform duration-300 lg:translate-x-0">
        <x-rings class="-bottom-60 -left-60 h-[520px] w-[520px] text-white" />

        <div class="relative flex items-center gap-3 border-b border-white/10 px-6 py-5">
            <x-brand-mark class="h-10 w-10" />
            <div>
                <div class="text-sm font-extrabold text-white">Klaten Shelter <span class="text-gold-400">89</span></div>
                <div class="text-[11px] font-medium text-navy-300">Panel Pengelola</div>
            </div>
            <button @click="mobileOpen = false" class="ml-auto text-navy-300 hover:text-white lg:hidden" aria-label="Tutup menu"><x-icon name="x" class="h-5 w-5" /></button>
        </div>

        <nav class="relative flex-1 space-y-0.5 overflow-y-auto px-4 pb-6">
            @foreach ($menu as $section)
                @php $visibleItems = collect($section['items'])->filter(fn ($item) => $canSee($item['division'])); @endphp
                @if ($visibleItems->isNotEmpty())
                    <div class="sidebar-group">{{ $section['group'] }}</div>
                    @foreach ($visibleItems as $item)
                        @php $badge = isset($item['badge']) ? ($item['badge'])() : 0; @endphp
                        <a href="{{ route($item['route']) }}" class="sidebar-link {{ request()->routeIs(...(array) $item['active']) ? 'active' : '' }}">
                            <x-icon :name="$item['icon']" />
                            <span class="flex-1">{{ $item['label'] }}</span>
                            @if ($badge > 0)
                                <span class="rounded-full bg-brick-500 px-2 py-0.5 text-[10px] font-bold text-white">{{ $badge }}</span>
                            @endif
                        </a>
                    @endforeach
                @endif
            @endforeach
        </nav>

        <div class="relative border-t border-white/10 p-4">
            <div class="flex items-center gap-3 rounded-xl bg-white/5 p-3">
                <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-gold-400 text-xs font-extrabold text-navy-950">{{ $user->initials() }}</span>
                <div class="min-w-0 flex-1">
                    <div class="truncate text-sm font-semibold text-white">{{ $user->name }}</div>
                    <div class="truncate text-[11px] text-navy-300">{{ $user->roleLabel() }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-lg p-1.5 text-navy-300 transition hover:bg-white/10 hover:text-brick-300" title="Keluar" aria-label="Keluar"><x-icon name="logout" class="h-4 w-4" /></button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex min-h-screen flex-col lg:pl-72">
        <header class="sticky top-0 z-30 border-b border-navy-100/80 bg-cream-100/85 backdrop-blur-lg">
            <div class="flex flex-wrap items-center gap-4 px-4 py-4 sm:px-8">
                <button @click="mobileOpen = true" class="rounded-xl p-2 text-navy-600 hover:bg-white lg:hidden" aria-label="Buka menu"><x-icon name="menu" class="h-5 w-5" /></button>
                <div class="min-w-0 flex-1">
                    @hasSection('breadcrumb')
                        <div class="text-xs font-medium text-navy-400">@yield('breadcrumb')</div>
                    @endif
                    <h1 class="truncate text-xl font-extrabold tracking-tight text-navy-900">@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @yield('actions')
                    <div class="hidden items-center gap-2 rounded-xl bg-white px-3 py-2 text-xs font-semibold text-navy-500 shadow-sm md:flex">
                        <x-icon name="calendar" class="h-4 w-4 text-gold-600" />
                        {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
                    </div>
                </div>
            </div>
        </header>

        <x-flash />

        <main class="flex-1 px-4 py-6 sm:px-8 sm:py-8">
            @if ($errors->any())
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-brick-200 bg-brick-50 p-4 text-sm text-brick-800">
                    <x-icon name="alert" class="mt-0.5 h-5 w-5 flex-shrink-0" />
                    <div>
                        <p class="font-bold">Periksa kembali isian Anda:</p>
                        <ul class="mt-1 list-disc space-y-0.5 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
