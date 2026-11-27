@extends('layouts.app')

@section('title', 'Coworking Space')

@section('content')
    <x-page-hero eyebrow="Pilar 03 · Coworking Space" title="Ruang kerja bersama untuk berkarya" description="Meja fleksibel, ruang rapat, internet cepat, dan komunitas yang saling mendukung — dipesan per jam.">
        <a href="{{ auth()->check() ? route('member.coworking.create') : route('register') }}" class="btn btn-gold btn-lg">Reservasi Sekarang <x-icon name="arrow-right" class="h-4 w-4" /></a>
    </x-page-hero>

    <section class="py-20">
        <div class="container-page">
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <p class="eyebrow">Pilihan Ruang</p>
                    <h2 class="heading-lg mt-3">Sesuaikan dengan cara kerja Anda</h2>
                </div>
                <p class="flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-navy-600 shadow-soft"><x-icon name="clock" class="h-4 w-4 text-gold-600" /> Buka {{ $openingTime }} – {{ $closingTime }} WIB</p>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ($spaces as $key => $space)
                    <div class="card flex flex-col p-6">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl {{ ['bg-sage-50 text-sage-600', 'bg-gold-50 text-gold-700', 'bg-brick-50 text-brick-600', 'bg-navy-50 text-navy-700'][$loop->index % 4] }}">
                            <x-icon :name="$space['per_person'] ? 'desk' : 'users'" />
                        </span>
                        <h3 class="mt-5 text-lg font-bold text-navy-900">{{ $space['label'] }}</h3>
                        <p class="mt-2 flex-1 text-sm text-navy-400">{{ $space['description'] }}</p>
                        <div class="mt-5 border-t border-navy-100 pt-4">
                            <p class="text-2xl font-extrabold text-navy-900">@rupiah($space['price_per_hour'])<span class="text-sm font-medium text-navy-400">/jam{{ $space['per_person'] ? '/orang' : '' }}</span></p>
                            <p class="mt-1 text-xs text-navy-400">Maks. {{ $space['max_people'] }} orang per pemesanan</p>
                        </div>
                        <a href="{{ auth()->check() ? route('member.coworking.create', ['space' => $key]) : route('register') }}" class="btn btn-outline mt-5 w-full">Pesan</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-20">
        <div class="container-page grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['wifi', 'Internet cepat'], ['lightning', 'Listrik & stopkontak'], ['desk', 'Layar presentasi'], ['heart', 'Pantry & musala']] as [$icon, $label])
                <div class="flex items-center gap-4 rounded-2xl bg-cream-100 p-5">
                    <x-icon :name="$icon" class="h-6 w-6 text-sage-600" />
                    <span class="font-semibold text-navy-800">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </section>
@endsection
