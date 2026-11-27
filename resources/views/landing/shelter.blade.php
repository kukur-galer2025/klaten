@extends('layouts.app')

@section('title', 'Rumah Singgah')

@section('content')
    <x-page-hero eyebrow="Pilar 01 · Rumah Singgah" title="Tempat singgah yang aman, terjangkau, dan manusiawi" description="Untuk warga Klaten yang datang ke Jakarta demi pekerjaan, pengobatan, pendidikan, atau kegiatan sosial.">
        <a href="{{ auth()->check() ? route('member.bookings.create') : route('register') }}" class="btn btn-gold btn-lg">Pesan Kamar <x-icon name="arrow-right" class="h-4 w-4" /></a>
    </x-page-hero>

    <section class="py-16">
        <div class="container-page grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['briefcase', 'Kerja', 'Pekerja & pencari kerja'], ['heart', 'Kesehatan', 'Pasien & pendamping'], ['academic', 'Pendidikan', 'Pelajar & peserta ujian'], ['users', 'Sosial', 'Kegiatan komunitas']] as [$icon, $title, $desc])
                <div class="card card-body flex items-center gap-4">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brick-50 text-brick-600"><x-icon :name="$icon" /></span>
                    <div>
                        <p class="font-bold text-navy-900">{{ $title }}</p>
                        <p class="text-sm text-navy-400">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="pb-20">
        <div class="container-page">
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <p class="eyebrow">Pilihan Kamar</p>
                    <h2 class="heading-lg mt-3">{{ $rooms->count() }} kamar tersedia</h2>
                </div>
                <p class="max-w-md text-sm text-navy-400">Harga dapat disubsidi bagi warga yang membutuhkan — sampaikan kondisi Anda pada catatan pemesanan.</p>
            </div>
            @if ($rooms->isEmpty())
                <div class="card mt-10"><x-empty-state icon="home" title="Belum ada kamar" description="Data kamar sedang disiapkan pengurus. Silakan kembali lagi nanti." /></div>
            @else
                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($rooms as $room)
                        @include('landing.partials.room-card', ['room' => $room])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="bg-white py-20">
        <div class="container-page grid gap-12 lg:grid-cols-2">
            <div>
                <p class="eyebrow">Cara Memesan</p>
                <h2 class="heading-lg mt-3">Empat langkah mudah</h2>
                <ol class="mt-8 space-y-5">
                    @foreach (['Daftar akun member dan lengkapi data diri (NIK).', 'Tunggu verifikasi pengurus (maks. 1×24 jam kerja).', 'Pilih kamar & tanggal, lalu ajukan booking.', 'Setelah disetujui, transfer dan unggah bukti pembayaran.'] as $step)
                        <li class="flex items-start gap-4">
                            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-navy-900 text-sm font-bold text-white">{{ $loop->iteration }}</span>
                            <p class="pt-1.5 font-medium text-navy-700">{{ $step }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
            <div class="rounded-3xl bg-cream-100 p-8">
                <h3 class="text-xl font-extrabold text-navy-900">Ketentuan penghuni</h3>
                <ul class="mt-5 space-y-3 text-sm text-navy-600">
                    @foreach (['Check-in mulai 14.00, check-out paling lambat 12.00 WIB.', 'Wajib menunjukkan KTP asli saat check-in.', 'Menjaga kebersihan, ketenangan, dan keamanan bersama.', 'Dilarang membawa barang terlarang & senjata.', 'Tamu lawan jenis hanya di area umum.', 'Laporkan keadaan darurat ke petugas atau menu Pengaduan.'] as $rule)
                        <li class="flex items-start gap-3"><x-icon name="check-circle" class="mt-0.5 h-5 w-5 flex-shrink-0 text-sage-500" />{{ $rule }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
@endsection
