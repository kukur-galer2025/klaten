@extends('layouts.member')

@section('title', $complaint->subject)

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('member.complaints.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-400 hover:text-navy-900"><x-icon name="arrow-left" class="h-4 w-4" /> Pengaduan saya</a>

        <div class="mt-3 flex flex-wrap items-center gap-2">
            <span class="font-mono text-sm font-semibold text-navy-400">{{ $complaint->complaint_code }}</span>
            <span class="{{ $complaint->statusBadge() }}">{{ $complaint->statusLabel() }}</span>
            <span class="{{ $complaint->priorityBadge() }}">{{ $complaint->priorityLabel() }}</span>
        </div>
        <h1 class="heading-lg mt-2">{{ $complaint->subject }}</h1>

        <div class="mt-8 space-y-4">
            <div class="flex gap-4">
                <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-gold-400 text-xs font-extrabold text-navy-950">{{ auth()->user()->initials() }}</span>
                <div class="card card-body flex-1">
                    <p class="text-xs text-navy-400">{{ $complaint->categoryLabel() }} · {{ $complaint->created_at->locale('id')->isoFormat('D MMM Y, HH:mm') }}</p>
                    <p class="mt-2 whitespace-pre-line text-navy-700">{{ $complaint->description }}</p>
                    @if ($complaint->attachment)
                        <p class="mt-3 flex items-center gap-2 text-xs text-navy-400"><x-icon name="document" class="h-4 w-4" /> Lampiran terkirim</p>
                    @endif
                </div>
            </div>

            @if ($complaint->response)
                <div class="flex gap-4">
                    <x-brand-mark class="h-10 w-10 flex-shrink-0" />
                    <div class="card card-body flex-1 border-sage-200 bg-sage-50/50">
                        <p class="text-xs text-navy-400">Tanggapan {{ $complaint->handledBy?->name ?? 'pengurus' }}{{ $complaint->resolved_at ? ' · '.$complaint->resolved_at->locale('id')->isoFormat('D MMM Y, HH:mm') : '' }}</p>
                        <p class="mt-2 whitespace-pre-line text-navy-700">{{ $complaint->response }}</p>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-3 rounded-2xl bg-cream-200/60 p-5 text-sm text-navy-500">
                    <x-icon name="clock" class="h-5 w-5" />
                    Pengaduan Anda sudah kami terima dan akan segera ditanggapi.
                </div>
            @endif
        </div>
    </div>
@endsection
