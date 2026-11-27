@extends('layouts.member')

@section('title', $virtualOffice->business_name)

@section('content')
    <a href="{{ route('member.virtual-offices.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-400 hover:text-navy-900"><x-icon name="arrow-left" class="h-4 w-4" /> Virtual office saya</a>

    <div class="mt-3 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="font-mono text-sm font-semibold text-navy-400">{{ $virtualOffice->registration_code }}</p>
            <h1 class="heading-lg mt-1">{{ $virtualOffice->business_name }}</h1>
        </div>
        <span class="{{ $virtualOffice->statusBadge() }} self-start text-sm sm:self-auto">{{ $virtualOffice->statusLabel() }}</span>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-7">
            @if (in_array($virtualOffice->status, ['rejected', 'suspended'], true) && $virtualOffice->notes)
                <div class="flex items-start gap-3 rounded-2xl border border-brick-200 bg-brick-50 p-5 text-sm text-brick-800">
                    <x-icon name="alert" class="h-5 w-5 flex-shrink-0" />
                    <div><p class="font-bold">Catatan pengurus</p><p class="mt-1">{{ $virtualOffice->notes }}</p></div>
                </div>
            @endif

            <div class="card card-body">
                <dl class="dl-grid">
                    <div><dt class="dl-term">Paket</dt><dd class="dl-detail">{{ $virtualOffice->planLabel() }} · @rupiah($virtualOffice->monthly_fee)/bln</dd></div>
                    <div><dt class="dl-term">Durasi</dt><dd class="dl-detail">{{ $virtualOffice->duration_months }} bulan</dd></div>
                    <div><dt class="dl-term">Masa aktif</dt><dd class="dl-detail">{{ $virtualOffice->start_date ? $virtualOffice->start_date->locale('id')->isoFormat('D MMM Y').' – '.$virtualOffice->end_date->locale('id')->isoFormat('D MMM Y') : 'Menunggu persetujuan' }}</dd></div>
                    <div><dt class="dl-term">Bidang usaha</dt><dd class="dl-detail">{{ $virtualOffice->business_type ?: '—' }}</dd></div>
                    <div><dt class="dl-term">NIB</dt><dd class="dl-detail">{{ $virtualOffice->nib ?: '—' }}</dd></div>
                    <div><dt class="dl-term">NPWP</dt><dd class="dl-detail">{{ $virtualOffice->npwp ?: '—' }}</dd></div>
                    @if ($virtualOffice->business_description)
                        <div class="sm:col-span-2"><dt class="dl-term">Deskripsi</dt><dd class="dl-detail font-normal">{{ $virtualOffice->business_description }}</dd></div>
                    @endif
                </dl>
            </div>

            @if ($virtualOffice->services_included)
                <div class="card card-body">
                    <h2 class="card-title">Layanan termasuk</h2>
                    <ul class="mt-4 grid gap-2 sm:grid-cols-2">
                        @foreach ($virtualOffice->services_included as $service)
                            <li class="flex items-center gap-2 text-sm text-navy-700"><x-icon name="check-circle" class="h-4 w-4 text-sage-500" />{{ $service }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="lg:col-span-5">
            <x-payment-panel :payable="$virtualOffice" :action="route('member.virtual-offices.payment', $virtualOffice)"
                             :can-pay="$virtualOffice->status === 'active'"
                             :locked-message="$virtualOffice->status === 'rejected' ? 'Tidak ada tagihan untuk pengajuan ini.' : 'Pembayaran dibuka setelah pengajuan disetujui pengurus.'" />
        </div>
    </div>
@endsection
