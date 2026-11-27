@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
    <x-page-hero eyebrow="Model Layanan" title="Lima pilar layanan Klaten Shelter 89" description="Dari tempat singgah hingga panggung internasional — layanan yang saling terhubung untuk membantu warga Klaten di Jakarta bertumbuh." />

    <section class="py-20">
        <div class="container-page space-y-6">
            @foreach ([
                ['01', 'Rumah Singgah', 'Akomodasi sementara yang aman, terjangkau, dan manusiawi untuk kebutuhan kerja, kesehatan, pendidikan, dan kegiatan sosial.', ['Kamar single, double, asrama & keluarga', 'Tarif harian atau bulanan', 'Subsidi bagi yang membutuhkan'], route('services.shelter'), 'Lihat Kamar', 'home', 'bg-brick-500', 'Misi sosial'],
                ['02', 'Virtual Office', 'Alamat usaha resmi dan dukungan administrasi bagi UMKM, profesional, dan pelaku usaha Klaten.', ['Alamat usaha di Jakarta', 'Penerimaan surat & paket', 'Akses ruang rapat'], route('services.vo'), 'Lihat Paket', 'building', 'bg-gold-400', 'Layanan produktif'],
                ['03', 'Coworking Space', 'Ruang kerja bersama dengan meja fleksibel, ruang rapat, internet, dan fasilitas pendukung.', ['Hot desk & dedicated desk', 'Ruang rapat & private office', 'Pemesanan per jam'], route('services.coworking'), 'Reservasi Ruang', 'desk', 'bg-sage-500', 'Layanan produktif'],
                ['04', 'Business Bootcamp', 'Pelatihan praktis, mentoring, inkubasi ide, dan pengembangan UMKM bersama mentor berpengalaman.', ['Kelas bisnis, teknologi, kreatif', 'Mentoring & inkubasi', 'Banyak kelas gratis'], route('services.bootcamp'), 'Lihat Jadwal', 'academic', 'bg-navy-700', 'Layanan produktif'],
            ] as [$no, $title, $desc, $points, $url, $cta, $icon, $tone, $fund])
                <div class="card grid overflow-hidden md:grid-cols-12">
                    <div class="relative flex items-center justify-center overflow-hidden {{ $tone }} p-10 md:col-span-4">
                        <x-rings class="h-[420px] w-[420px] text-white" />
                        <div class="relative text-center text-white">
                            <x-icon :name="$icon" class="mx-auto h-14 w-14" />
                            <p class="mt-3 text-5xl font-extrabold opacity-90">{{ $no }}</p>
                        </div>
                    </div>
                    <div class="p-8 md:col-span-8 md:p-10">
                        <span class="badge tone-muted">{{ $fund }}</span>
                        <h2 class="mt-3 text-2xl font-extrabold text-navy-900">{{ $title }}</h2>
                        <p class="mt-3 text-navy-400">{{ $desc }}</p>
                        <ul class="mt-5 grid gap-2 sm:grid-cols-3">
                            @foreach ($points as $point)
                                <li class="flex items-start gap-2 text-sm font-medium text-navy-700"><x-icon name="check" class="mt-0.5 h-4 w-4 flex-shrink-0 text-sage-500" />{{ $point }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ $url }}" class="btn btn-primary mt-7">{{ $cta }} <x-icon name="arrow-right" class="h-4 w-4" /></a>
                    </div>
                </div>
            @endforeach

            <div id="talenta-global" class="relative scroll-mt-28 overflow-hidden rounded-2xl bg-navy-900 p-8 md:p-10">
                <x-rings class="-right-40 -top-40 h-[520px] w-[520px] text-white" />
                <div class="relative grid gap-8 md:grid-cols-12 md:items-center">
                    <div class="md:col-span-8">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brick-500 text-sm font-extrabold text-white">05</span>
                        <h2 class="mt-4 text-2xl font-extrabold text-white">Program Talenta Global</h2>
                        <p class="mt-3 text-navy-200">Fasilitasi pengembangan talenta dan akses peluang internasional melalui program khusus.</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 p-6 backdrop-blur md:col-span-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-gold-400">Catatan</p>
                        <p class="mt-2 text-sm text-navy-100">Program ini memiliki proposal, anggaran, dan tata kelola tersendiri. Dananya dicatat pada buku kas terpisah.</p>
                        <a href="{{ route('contact') }}" class="btn btn-gold btn-sm mt-4">Tanyakan program</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Model pendanaan --}}
    <section class="bg-white py-20">
        <div class="container-page">
            <p class="eyebrow">Keberlanjutan Keuangan</p>
            <h2 class="heading-lg mt-3">Model pendanaan yang sehat dan terpisah</h2>
            <div class="mt-10 grid gap-6 md:grid-cols-2">
                <div class="card-accent accent-brick">
                    <h3 class="text-lg font-bold text-navy-900">Misi sosial</h3>
                    <p class="mt-2 text-navy-400">Rumah singgah, subsidi layanan, dan bantuan darurat. Sumber: donasi, dukungan komunitas, sponsor kamar, dan CSR.</p>
                </div>
                <div class="card-accent accent-sage">
                    <h3 class="text-lg font-bold text-navy-900">Layanan produktif</h3>
                    <p class="mt-2 text-navy-400">Virtual office, coworking, sewa ruang rapat, bootcamp, dan kemitraan usaha. Sumber: biaya keanggotaan dan layanan.</p>
                </div>
            </div>
            <div class="mt-6 rounded-2xl bg-navy-900 p-8">
                <p class="text-sm font-bold uppercase tracking-wider text-gold-400">Prinsip Pemisahan Dana</p>
                <p class="mt-3 text-navy-100">Dana sosial, pendapatan layanan, dana operasional, serta dana program khusus dicatat terpisah. Dana program khusus — termasuk Program Talenta Global — mengikuti proposal, pembukuan, dan perjanjian tersendiri.</p>
            </div>
        </div>
    </section>
@endsection
