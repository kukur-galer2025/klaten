@extends('layouts.app')

@section('title', 'Business Bootcamp')

@section('content')
    <x-page-hero eyebrow="Pilar 04 · Business Bootcamp" title="Pelatihan praktis untuk bertumbuh" description="Mentoring, inkubasi ide, dan pengembangan UMKM bersama praktisi dan alumni yang ingin berbagi pengalaman." />

    <section class="py-16">
        <div class="container-page">
            <x-filter-tabs :options="\App\Models\Bootcamp::CATEGORIES" param="category" all-label="Semua kategori" class="w-fit max-w-full" />

            @if ($bootcamps->isEmpty())
                <div class="card mt-8">
                    <x-empty-state icon="academic" title="Belum ada bootcamp terbuka" description="Jadwal bootcamp berikutnya sedang disiapkan. Ikuti kami dan cek kembali secara berkala." />
                </div>
            @else
                <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($bootcamps as $bootcamp)
                        @include('landing.partials.bootcamp-card', ['bootcamp' => $bootcamp])
                    @endforeach
                </div>
                <div class="mt-10">{{ $bootcamps->links() }}</div>
            @endif
        </div>
    </section>

    <section class="pb-20">
        <div class="container-page">
            <div class="relative overflow-hidden rounded-3xl bg-sage-600 p-10 md:p-14">
                <x-rings class="-right-40 -top-40 h-[520px] w-[520px] text-white" />
                <div class="relative grid gap-8 md:grid-cols-2 md:items-center">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-gold-300">Berkontribusi</p>
                        <h2 class="mt-3 text-3xl font-extrabold text-white">Jadilah mentor atau mitra pelatihan</h2>
                        <p class="mt-3 text-sage-100">Bagikan keahlian Anda untuk generasi berikutnya. Kami terbuka bagi profesional, alumni, komunitas, dan dunia usaha.</p>
                    </div>
                    <div class="md:text-right">
                        <a href="{{ route('network', ['sebagai' => 'mentor']) }}#gabung" class="btn btn-lg bg-white text-sage-700 hover:bg-cream-100">Daftar Jadi Mentor <x-icon name="arrow-right" class="h-4 w-4" /></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
