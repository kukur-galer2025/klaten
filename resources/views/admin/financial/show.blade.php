@extends('layouts.admin')

@section('title', $record->record_code)
@section('page-title', 'Transaksi '.$record->record_code)
@section('breadcrumb', 'Buku Kas')

@section('content')
    @php $user = auth()->user(); @endphp

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="card overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-6 {{ $record->type === 'income' ? 'bg-sage-600' : 'bg-brick-500' }} text-white">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-white/70">{{ $record->typeLabel() }} · {{ $record->fundCategoryLabel() }}</p>
                        <p class="mt-1 text-3xl font-extrabold">{{ $record->type === 'income' ? '+' : '−' }}@rupiah($record->amount)</p>
                    </div>
                    <span class="{{ $record->statusBadge() }}">{{ $record->statusLabel() }}</span>
                </div>
                <div class="card-body">
                    <dl class="dl-grid">
                        <div class="sm:col-span-2"><dt class="dl-term">Keterangan</dt><dd class="dl-detail">{{ $record->description }}</dd></div>
                        <div><dt class="dl-term">Pos anggaran</dt><dd class="dl-detail">{{ $record->category }}</dd></div>
                        <div><dt class="dl-term">Tanggal</dt><dd class="dl-detail">{{ $record->transaction_date->locale('id')->isoFormat('D MMMM Y') }}</dd></div>
                        <div><dt class="dl-term">Dicatat oleh</dt><dd class="dl-detail">{{ $record->recordedBy?->name ?? '—' }} · {{ $record->created_at->locale('id')->isoFormat('D MMM Y, HH:mm') }}</dd></div>
                        <div><dt class="dl-term">{{ $record->status === 'rejected' ? 'Ditolak oleh' : 'Disetujui oleh' }}</dt><dd class="dl-detail">{{ $record->approvedBy ? $record->approvedBy->name.' · '.$record->approved_at->locale('id')->isoFormat('D MMM Y, HH:mm') : '—' }}</dd></div>
                        @if ($record->rejection_reason)
                            <div class="sm:col-span-2"><dt class="dl-term">Alasan penolakan</dt><dd class="dl-detail font-normal text-brick-700">{{ $record->rejection_reason }}</dd></div>
                        @endif
                        @if ($record->notes)
                            <div class="sm:col-span-2"><dt class="dl-term">Catatan</dt><dd class="dl-detail font-normal">{{ $record->notes }}</dd></div>
                        @endif
                    </dl>
                </div>

                @if ($record->status === 'pending')
                    <div class="flex flex-wrap items-center gap-2 border-t border-navy-100 px-6 py-4">
                        @if ($record->canBeReviewedBy($user))
                            <form method="POST" action="{{ route('admin.financial.approve', $record) }}">@csrf @method('PATCH')<button class="btn btn-success"><x-icon name="check" class="h-4 w-4" /> Setujui</button></form>
                            <x-reason-modal :action="route('admin.financial.reject', $record)" label="Tolak" title="Tolak catatan keuangan" description="Jelaskan alasan agar pencatat dapat memperbaiki." />
                        @elseif ($user->canAccess('approver'))
                            <p class="text-sm text-navy-400">Anda yang mencatat transaksi ini — persetujuan harus dilakukan pejabat lain.</p>
                        @endif
                        @if ($record->isEditable() && $user->canAccess('keuangan'))
                            <a href="{{ route('admin.financial.edit', $record) }}" class="btn btn-outline ml-auto"><x-icon name="pencil" class="h-4 w-4" /> Ubah</a>
                            <form method="POST" action="{{ route('admin.financial.destroy', $record) }}" onsubmit="return confirm('Tarik kembali catatan ini?')">@csrf @method('DELETE')<button class="btn btn-danger"><x-icon name="trash" class="h-4 w-4" /></button></form>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-6 lg:col-span-4">
            <div class="card card-body">
                <h2 class="card-title">Bukti</h2>
                @if ($record->proof)
                    <a href="{{ route('admin.files.show', $record->proof) }}" target="_blank" rel="noopener" class="btn btn-outline mt-3 w-full"><x-icon name="document" class="h-4 w-4" /> Lihat bukti transaksi</a>
                @elseif ($record->isAutomatic())
                    <p class="mt-2 text-sm text-navy-400">Transaksi otomatis — bukti melekat pada data sumber.</p>
                @else
                    <p class="mt-2 text-sm text-navy-400">Belum ada bukti diunggah.</p>
                @endif
            </div>

            @if ($record->isAutomatic())
                <div class="card card-body">
                    <h2 class="card-title">Sumber transaksi</h2>
                    <p class="mt-2 text-sm text-navy-500">{{ class_basename($record->reference_type) }} #{{ $record->reference_id }}</p>
                    @php
                        $source = $record->reference;
                        $sourceUrl = match (true) {
                            $source instanceof \App\Models\Donation => route('admin.donations.show', $source),
                            $source instanceof \App\Models\Booking && $user->canAccess('singgah') => route('admin.bookings.show', $source),
                            $source instanceof \App\Models\VirtualOffice && $user->canAccess('produktif') => route('admin.virtual-offices.show', $source),
                            $source instanceof \App\Models\CoworkingReservation && $user->canAccess('produktif') => route('admin.coworking.show', $source),
                            $source instanceof \App\Models\BootcampRegistration && $user->canAccess('bootcamp') => route('admin.bootcamps.show', $source->bootcamp_id),
                            default => null,
                        };
                    @endphp
                    @if ($sourceUrl)
                        <a href="{{ $sourceUrl }}" class="btn btn-outline btn-sm mt-3 w-full">Buka data sumber</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
