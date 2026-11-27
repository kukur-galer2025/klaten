@extends('layouts.admin')

@section('title', 'Pengaduan')
@section('page-title', 'Pengaduan')
@section('breadcrumb', 'Mekanisme keluhan')

@section('content')
    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        <x-filter-tabs :options="\App\Models\Complaint::STATUS_LABELS" :counts="$counts" />
        <form method="GET" class="flex flex-wrap gap-2">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <select name="priority" class="input w-auto" onchange="this.form.submit()">
                <option value="">Semua prioritas</option>
                @foreach (\App\Models\Complaint::PRIORITIES as $value => $label)
                    <option value="{{ $value }}" @selected(request('priority') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="category" class="input w-auto" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach (\App\Models\Complaint::CATEGORIES as $value => $label)
                    <option value="{{ $value }}" @selected(request('category') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <div class="relative">
                <x-icon name="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-navy-300" />
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Kode, judul, pelapor…" class="input w-56 pl-9">
            </div>
        </form>
    </div>

    <div class="card mt-6 overflow-hidden">
        @if ($complaints->isEmpty())
            <x-empty-state icon="check-circle" title="Tidak ada pengaduan" description="Tidak ada data yang cocok dengan filter." />
        @else
            <ul class="divide-y divide-navy-100">
                @foreach ($complaints as $complaint)
                    <li>
                        <a href="{{ route('admin.complaints.show', $complaint) }}" class="flex flex-wrap items-center gap-4 px-6 py-4 transition hover:bg-cream-50">
                            <span class="{{ $complaint->priorityBadge() }} w-20 justify-center">{{ $complaint->priorityLabel() }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold text-navy-900">{{ $complaint->subject }}</p>
                                <p class="text-xs text-navy-400">{{ $complaint->complaint_code }} · {{ $complaint->categoryLabel() }} · {{ $complaint->reporter_name }}{{ $complaint->user_id ? ' (member)' : '' }} · {{ $complaint->created_at->locale('id')->diffForHumans() }}</p>
                            </div>
                            @if ($complaint->handledBy)
                                <span class="hidden text-xs text-navy-400 md:block">PIC: {{ $complaint->handledBy->name }}</span>
                            @endif
                            <span class="{{ $complaint->statusBadge() }}">{{ $complaint->statusLabel() }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    <div class="mt-6">{{ $complaints->links() }}</div>
@endsection
