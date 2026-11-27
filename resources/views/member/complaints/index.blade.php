@extends('layouts.member')

@section('title', 'Pengaduan')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="eyebrow">Mekanisme Keluhan</p>
            <h1 class="heading-lg mt-1">Pengaduan saya</h1>
        </div>
        <a href="{{ route('member.complaints.create') }}" class="btn btn-accent"><x-icon name="plus" class="h-4 w-4" /> Buat Pengaduan</a>
    </div>

    <div class="card mt-8 overflow-hidden">
        @if ($complaints->isEmpty())
            <x-empty-state icon="chat" title="Belum ada pengaduan" description="Sampaikan keluhan atau masukan tentang fasilitas, pelayanan, maupun keamanan." />
        @else
            <ul class="divide-y divide-navy-100">
                @foreach ($complaints as $complaint)
                    <li>
                        <a href="{{ route('member.complaints.show', $complaint) }}" class="flex flex-wrap items-center gap-4 px-6 py-4 transition hover:bg-cream-50">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-cream-100 text-navy-500"><x-icon name="chat" class="h-5 w-5" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-bold text-navy-900">{{ $complaint->subject }}</p>
                                <p class="text-xs text-navy-400">{{ $complaint->complaint_code }} · {{ $complaint->categoryLabel() }} · {{ $complaint->created_at->locale('id')->diffForHumans() }}</p>
                            </div>
                            <span class="{{ $complaint->priorityBadge() }}">{{ $complaint->priorityLabel() }}</span>
                            <span class="{{ $complaint->statusBadge() }}">{{ $complaint->statusLabel() }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    <div class="mt-6">{{ $complaints->links() }}</div>
@endsection
