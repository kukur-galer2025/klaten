@extends('layouts.admin')

@section('title', $complaint->complaint_code)
@section('page-title', $complaint->subject)
@section('breadcrumb', 'Pengaduan / '.$complaint->complaint_code)

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-8">
            <div class="card card-body">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="{{ $complaint->statusBadge() }}">{{ $complaint->statusLabel() }}</span>
                    <span class="{{ $complaint->priorityBadge() }}">Prioritas {{ $complaint->priorityLabel() }}</span>
                    <span class="badge tone-muted">{{ $complaint->categoryLabel() }}</span>
                    <span class="ml-auto text-xs text-navy-400">{{ $complaint->created_at->locale('id')->isoFormat('D MMMM Y, HH:mm') }}</span>
                </div>
                <p class="mt-5 whitespace-pre-line leading-relaxed text-navy-700">{{ $complaint->description }}</p>
                @if ($complaint->attachment)
                    <a href="{{ route('admin.files.show', $complaint->attachment) }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm mt-5"><x-icon name="document" class="h-4 w-4" /> Lihat lampiran</a>
                @endif
            </div>

            @if ($complaint->response)
                <div class="card card-body border-sage-200 bg-sage-50/50">
                    <p class="text-xs font-bold uppercase tracking-wider text-sage-700">Tanggapan terakhir · {{ $complaint->handledBy?->name }}</p>
                    <p class="mt-2 whitespace-pre-line text-navy-700">{{ $complaint->response }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.complaints.respond', $complaint) }}" class="card">
                @csrf @method('PATCH')
                <div class="card-header"><h2 class="card-title">{{ $complaint->response ? 'Perbarui tanggapan' : 'Tanggapi pengaduan' }}</h2></div>
                <div class="card-body space-y-5">
                    <x-field name="response" label="Tanggapan untuk pelapor" required>
                        <textarea id="response" name="response" rows="5" required class="input" placeholder="Jelaskan tindak lanjut yang dilakukan…">{{ old('response', $complaint->response) }}</textarea>
                    </x-field>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-field name="status" label="Status" required>
                            <select id="status" name="status" class="input">
                                @foreach (['in_progress', 'resolved', 'closed'] as $status)
                                    <option value="{{ $status }}" @selected(old('status', $complaint->status === 'open' ? 'in_progress' : $complaint->status) === $status)>{{ \App\Models\Complaint::STATUS_LABELS[$status] }}</option>
                                @endforeach
                            </select>
                        </x-field>
                        <x-field name="priority" label="Prioritas">
                            <select id="priority" name="priority" class="input">
                                @foreach (\App\Models\Complaint::PRIORITIES as $value => $label)
                                    <option value="{{ $value }}" @selected(old('priority', $complaint->priority) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </x-field>
                    </div>
                </div>
                <div class="flex justify-end border-t border-navy-100 px-6 py-4">
                    <button class="btn btn-primary"><x-icon name="chat" class="h-4 w-4" /> Simpan Tanggapan</button>
                </div>
            </form>
        </div>

        <div class="lg:col-span-4">
            <div class="card card-body">
                <h2 class="card-title">Pelapor</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div><dt class="dl-term">Nama</dt><dd class="dl-detail">{{ $complaint->reporter_name }}</dd></div>
                    <div><dt class="dl-term">Email</dt><dd class="dl-detail">{{ $complaint->reporter_email ?: '—' }}</dd></div>
                    <div><dt class="dl-term">Telepon</dt><dd class="dl-detail">{{ $complaint->reporter_phone ?: '—' }}</dd></div>
                </dl>
                @if ($complaint->user?->member && auth()->user()->canAccess('singgah'))
                    <a href="{{ route('admin.members.show', $complaint->user->member) }}" class="btn btn-outline btn-sm mt-4 w-full">Profil member</a>
                @endif
                @if ($complaint->resolved_at)
                    <p class="mt-4 rounded-xl bg-sage-50 p-3 text-xs text-sage-800">Diselesaikan {{ $complaint->resolved_at->locale('id')->isoFormat('D MMM Y, HH:mm') }}</p>
                @endif
            </div>
        </div>
    </div>
@endsection
