@extends('layouts.admin')

@section('title', 'Donasi '.$donation->donation_code)
@section('page-title', 'Donasi '.$donation->donation_code)
@section('breadcrumb', 'Donasi & Sponsor')

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-8">
            <div class="card overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-4 bg-navy-900 px-6 py-6 text-white">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-navy-300">{{ $donation->typeLabel() }} · {{ $donation->fundCategoryLabel() }}</p>
                        <p class="mt-1 text-3xl font-extrabold">@rupiah($donation->amount)</p>
                    </div>
                    <span class="{{ $donation->statusBadge() }}">{{ $donation->statusLabel() }}</span>
                </div>
                <div class="card-body">
                    <dl class="dl-grid">
                        <div><dt class="dl-term">Donatur</dt><dd class="dl-detail">{{ $donation->donor_name }}{{ $donation->is_anonymous ? ' (anonim di publik)' : '' }}</dd></div>
                        <div><dt class="dl-term">Tanggal</dt><dd class="dl-detail">{{ $donation->donated_at->locale('id')->isoFormat('D MMMM Y') }}</dd></div>
                        <div><dt class="dl-term">Email</dt><dd class="dl-detail">{{ $donation->donor_email ?: '—' }}</dd></div>
                        <div><dt class="dl-term">Telepon</dt><dd class="dl-detail">{{ $donation->donor_phone ?: '—' }}</dd></div>
                        <div><dt class="dl-term">Metode</dt><dd class="dl-detail">{{ $donation->paymentMethodLabel() }}</dd></div>
                        <div><dt class="dl-term">Diproses oleh</dt><dd class="dl-detail">{{ $donation->confirmedBy?->name ?? '—' }}</dd></div>
                        @if ($donation->notes)
                            <div class="sm:col-span-2"><dt class="dl-term">Catatan</dt><dd class="dl-detail whitespace-pre-line font-normal">{{ $donation->notes }}</dd></div>
                        @endif
                    </dl>
                </div>
                @if ($donation->status === 'pending' && auth()->user()->canAccess('keuangan'))
                    <div class="flex flex-wrap gap-2 border-t border-navy-100 px-6 py-4">
                        <form method="POST" action="{{ route('admin.donations.confirm', $donation) }}" onsubmit="return confirm('Konfirmasi dana sudah diterima di rekening?')">
                            @csrf @method('PATCH')
                            <button class="btn btn-success"><x-icon name="check" class="h-4 w-4" /> Konfirmasi Diterima</button>
                        </form>
                        <x-reason-modal :action="route('admin.donations.reject', $donation)" label="Tolak" title="Tolak donasi" description="Misalnya: dana tidak ditemukan di rekening." />
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-6 lg:col-span-4">
            <div class="card card-body space-y-3">
                <h2 class="card-title">Bukti transfer</h2>
                @if ($donation->payment_proof)
                    <a href="{{ route('admin.files.show', $donation->payment_proof) }}" target="_blank" rel="noopener" class="btn btn-outline w-full"><x-icon name="document" class="h-4 w-4" /> Lihat bukti</a>
                @else
                    <p class="text-sm text-navy-400">Tidak ada bukti yang diunggah.</p>
                @endif
            </div>

            <div class="card card-body">
                <h2 class="card-title">Buku kas</h2>
                @if ($donation->financialRecord)
                    <a href="{{ route('admin.financial.show', $donation->financialRecord) }}" class="mt-3 flex items-center justify-between rounded-xl bg-sage-50 px-4 py-3 text-sm font-semibold text-sage-800 hover:bg-sage-100">
                        <span>{{ $donation->financialRecord->record_code }}</span>
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                @else
                    <p class="mt-2 text-sm text-navy-400">Akan tercatat otomatis setelah donasi dikonfirmasi.</p>
                @endif
            </div>

            @if ($donation->status !== 'confirmed' && auth()->user()->canAccess('keuangan'))
                <form method="POST" action="{{ route('admin.donations.destroy', $donation) }}" onsubmit="return confirm('Hapus data donasi ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-ghost btn-sm w-full text-brick-600"><x-icon name="trash" class="h-4 w-4" /> Hapus</button>
                </form>
            @endif
        </div>
    </div>
@endsection
