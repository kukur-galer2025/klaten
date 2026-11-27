<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $attributes->has('title') ? $attributes->get('title').' · ' : '' }}Klaten Shelter 89</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream-100">
    <x-flash />

    <div class="flex min-h-screen">
        {{-- Brand panel --}}
        <aside class="bg-hero relative hidden w-[44%] flex-col justify-between overflow-hidden p-12 text-white lg:flex">
            <x-rings class="-right-48 top-1/2 h-[720px] w-[720px] -translate-y-1/2 text-white" />

            <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                <x-brand-mark class="h-11 w-11" />
                <span class="text-lg font-extrabold">Klaten Shelter <span class="text-gold-400">89</span></span>
            </a>

            <div class="relative max-w-md">
                <p class="eyebrow !text-gold-400">Rumah Bersama · Pusat Koneksi · Pemberdayaan</p>
                <h2 class="mt-4 text-4xl font-extrabold leading-tight">Dari Klaten<br>untuk Indonesia.</h2>
                <p class="mt-4 text-navy-200">Satu akun untuk mengakses rumah singgah, virtual office, coworking, dan bootcamp bersama komunitas warga Klaten di Jakarta.</p>

                <div class="mt-10 space-y-4">
                    @foreach ([['home', 'Tempat singgah yang aman & terjangkau'], ['link', 'Terhubung dengan mentor, profesional & mitra'], ['trending', 'Bertumbuh lewat pelatihan & inkubasi usaha']] as [$icon, $text])
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 text-gold-400"><x-icon :name="$icon" class="h-[18px] w-[18px]" /></span>
                            <span class="text-sm font-medium text-navy-100">{{ $text }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <p class="relative text-xs font-bold uppercase tracking-[0.2em] text-navy-300">Saling Membantu · Bertumbuh · Berkarya</p>
        </aside>

        {{-- Form --}}
        <main class="flex flex-1 flex-col">
            <div class="flex items-center justify-between px-6 py-5 sm:px-10">
                <a href="{{ route('home') }}" class="flex items-center gap-2 lg:invisible">
                    <x-brand-mark class="h-9 w-9" />
                    <span class="text-sm font-extrabold text-navy-900">Klaten Shelter <span class="text-brick-500">89</span></span>
                </a>
                <a href="{{ route('home') }}" class="flex items-center gap-1.5 text-sm font-semibold text-navy-500 hover:text-navy-900">
                    <x-icon name="arrow-left" class="h-4 w-4" /> Beranda
                </a>
            </div>
            <div class="flex flex-1 items-center justify-center px-6 pb-12 sm:px-10">
                <div class="w-full {{ $attributes->get('width', 'max-w-md') }}">
                    {{ $slot }}
                </div>
            </div>
        </main>
    </div>
</body>
</html>
