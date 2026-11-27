@extends('layouts.admin')

@section('title', $virtualOffice->business_name)
@section('page-title', $virtualOffice->business_name)
@section('breadcrumb', 'Virtual Office / '.$virtualOffice->registration_code)

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Data usaha</h2>
                    <span class="{{ $virtualOffice->statusBadge() }}">{{ $virtualOffice->statusLabel() }}</span>
                </div>
                <div class="card-body">
                    <dl class="dl-grid">
                        <div><dt class="dl-term">Paket</dt><dd class="dl-detail">{{ $virtualOffice->planLabel() }} · @rupiah($virtualOffice->monthly_fee)/bln</dd></div>
                        <div><dt class="dl-term">Durasi</dt><dd class="dl-detail">{{ $virtualOffice->duration_months }} bulan</dd></div>
                        <div><dt class="dl-term">Bidang usaha</dt><dd class="dl-detail">{{ $virtualOffice->business_type ?: '—' }}</dd></div>
                        <div><dt class="dl-term">Masa aktif</dt><dd class="dl-detail">{{ $virtualOffice->start_date ? $virtualOffice->start_date->locale('id')->isoFormat('D MMM Y').' – '.$virtualOffice->end_date->locale('id')->isoFormat('D MMM Y') : '—' }}</dd></div>
                        <div><dt class="dl-term">NIB</dt><dd class="dl-detail font-mono">{{ $virtualOffice->nib ?: '—' }}</dd></div>
                        <div><dt class="dl-term">NPWP</dt><dd class="dl-detail font-mono">{{ $virtualOffice->npwp ?: '—' }}</dd></div>
                        @if ($virtualOffice->business_description)
                            <div class="sm:col-span-2"><dt class="dl-term">Deskripsi</dt><dd class="dl-detail font-normal">{{ $virtualOffice->business_description }}</dd></div>
                        @endif
                        @if ($virtualOffice->notes)
                            <div class="sm:col-span-2"><dt class="dl-term">Catatan</dt><dd class="dl-detail font-normal">{{ $virtualOffice->notes }}</dd></div>
                        @endif
                    </dl>
                </div>
                <div class="flex flex-wrap items-end gap-2 border-t border-navy-100 px-6 py-4">
                    @if ($virtualOffice->status === 'pending')
                        <form method="POST" action="{{ route('admin.virtual-offices.approve', $virtualOffice) }}" class="flex items-end gap-2">
                            @csrf @method('PATCH')
                            <div>
                                <label for="start_date" class="label">Mulai aktif</label>
                                <input id="start_date" type="date" name="start_date" value="{{ today()->toDateString() }}" required class="input">
                            </div>
                            <button class="btn btn-success"><x-icon name="check" class="h-4 w-4" /> Setujui & Aktifkan</button>
                        </form>
                        <x-reason-modal :action="route('admin.virtual-offices.reject', $virtualOffice)" label="Tolak" title="Tolak pengajuan virtual office" />
                    @elseif ($virtualOffice->status === 'active')
                        <x-reason-modal :action="route('admin.virtual-offices.suspend', $virtualOffice)" label="Tangguhkan" title="Tangguhkan virtual office" description="Misalnya karena pelanggaran ketentuan penggunaan alamat." submit="Tangguhkan" icon="lock" />
                    @elseif ($virtualOffice->status === 'suspended')
                        <form method="POST" action="{{ route('admin.virtual-offices.activate', $virtualOffice) }}">@csrf @method('PATCH')<button class="btn btn-success">Aktifkan Kembali</button></form>
                    @endif
                </div>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-4">
            <div class="card card-body">
                <h2 class="card-title">Pemohon</h2>
                <p class="mt-3 font-bold text-navy-900">{{ $virtualOffice->user->name }}</p>
                <p class="text-sm text-navy-400">{{ $virtualOffice->user->email }}</p>
                @if ($virtualOffice->user->member)
                    <a href="{{ route('admin.members.show', $virtualOffice->user->member) }}" class="btn btn-outline btn-sm mt-4 w-full">Profil member</a>
                @endif
            </div>
            @unless ($virtualOffice->status === 'rejected')
                <x-admin.payment-panel :payable="$virtualOffice" :action="route('admin.virtual-offices.payment', $virtualOffice)" />
            @endunless
        </div>
    </div>
@endsection
