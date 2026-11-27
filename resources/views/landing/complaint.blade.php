@extends('layouts.app')

@section('title', 'Pengaduan')

@section('content')
    <x-page-hero eyebrow="Mekanisme Keluhan" title="Sampaikan keluhan & masukan Anda" description="Setiap laporan dicatat dengan kode unik, ditangani petugas, dan dapat ditelusuri. Untuk keadaan darurat, hubungi petugas jaga secara langsung." />

    <section class="py-16">
        <div class="container-page grid gap-8 lg:grid-cols-12">
            <form method="POST" action="{{ route('complaint.submit') }}" enctype="multipart/form-data" class="card lg:col-span-8">
                @csrf
                <div class="card-header">
                    <h2 class="card-title">Formulir Pengaduan</h2>
                    @auth
                        <a href="{{ route('member.complaints.create') }}" class="text-sm font-semibold text-brick-600">Kirim dari akun member →</a>
                    @endauth
                </div>
                <div class="card-body space-y-5">
                    <div class="grid gap-5 sm:grid-cols-3">
                        <x-field name="reporter_name" label="Nama" required>
                            <input id="reporter_name" type="text" name="reporter_name" value="{{ old('reporter_name', auth()->user()?->name) }}" required class="input">
                        </x-field>
                        <x-field name="reporter_email" label="Email">
                            <input id="reporter_email" type="email" name="reporter_email" value="{{ old('reporter_email', auth()->user()?->email) }}" class="input">
                        </x-field>
                        <x-field name="reporter_phone" label="No. WhatsApp">
                            <input id="reporter_phone" type="tel" name="reporter_phone" value="{{ old('reporter_phone') }}" class="input">
                        </x-field>
                    </div>

                    @include('partials.complaint-fields')

                    <button type="submit" class="btn btn-primary btn-lg w-full sm:w-auto"><x-icon name="chat" class="h-5 w-5" /> Kirim Pengaduan</button>
                </div>
            </form>

            <aside class="space-y-5 lg:col-span-4">
                <div class="card card-body">
                    <h3 class="font-bold text-navy-900">Bagaimana kami menindaklanjuti?</h3>
                    <ol class="mt-4 space-y-4">
                        @foreach ([['Diterima', 'Laporan tercatat dengan kode unik.'], ['Diproses', 'Petugas divisi terkait menanganinya.'], ['Selesai', 'Anda menerima tanggapan tertulis.']] as [$title, $desc])
                            <li class="flex gap-3">
                                <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full {{ ['bg-brick-500', 'bg-gold-400', 'bg-sage-500'][$loop->index] }} text-xs font-bold text-white">{{ $loop->iteration }}</span>
                                <div>
                                    <p class="text-sm font-bold text-navy-900">{{ $title }}</p>
                                    <p class="text-sm text-navy-400">{{ $desc }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
                <div class="rounded-2xl bg-brick-500 p-6 text-white">
                    <x-icon name="alert" class="h-6 w-6" />
                    <p class="mt-3 font-bold">Keadaan darurat?</p>
                    <p class="mt-1 text-sm text-brick-100">Pilih prioritas “Darurat” dan segera hubungi petugas jaga{{ config('shelter.contact.phone') ? ' di '.config('shelter.contact.phone') : '' }}. Untuk ancaman keselamatan, hubungi 112.</p>
                </div>
                <div class="rounded-2xl bg-white p-6 text-sm text-navy-500 shadow-soft">
                    <x-icon name="lock" class="h-5 w-5 text-sage-500" />
                    <p class="mt-2">Identitas pelapor dijaga kerahasiaannya dan hanya diakses petugas yang berwenang.</p>
                </div>
            </aside>
        </div>
    </section>
@endsection
