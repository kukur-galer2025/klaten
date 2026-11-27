@extends('layouts.member')

@section('title', 'Buat Pengaduan')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('member.complaints.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-400 hover:text-navy-900"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
        <h1 class="heading-lg mt-3">Buat pengaduan</h1>
        <p class="muted mt-2">Pengaduan dikirim atas nama {{ auth()->user()->name }} dan dapat Anda pantau dari halaman ini.</p>

        <form method="POST" action="{{ route('member.complaints.store') }}" enctype="multipart/form-data" class="card card-body mt-8 space-y-5">
            @csrf
            @include('partials.complaint-fields')
            <div class="flex justify-end gap-3">
                <a href="{{ route('member.complaints.index') }}" class="btn btn-outline">Batal</a>
                <button class="btn btn-primary"><x-icon name="chat" class="h-4 w-4" /> Kirim Pengaduan</button>
            </div>
        </form>
    </div>
@endsection
