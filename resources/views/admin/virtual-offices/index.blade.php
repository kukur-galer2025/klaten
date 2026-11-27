@extends('layouts.admin')

@section('title', 'Virtual Office')
@section('page-title', 'Virtual office')
@section('breadcrumb', 'Virtual Office & Coworking')

@section('content')
    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        <x-filter-tabs :options="\App\Models\VirtualOffice::STATUS_LABELS" :counts="$counts" />
        <form method="GET" class="flex gap-2">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <select name="plan" class="input w-auto" onchange="this.form.submit()">
                <option value="">Semua paket</option>
                @foreach (\App\Models\VirtualOffice::plans() as $key => $plan)
                    <option value="{{ $key }}" @selected(request('plan') === $key)>{{ $plan['label'] }}</option>
                @endforeach
            </select>
            <div class="relative">
                <x-icon name="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-navy-300" />
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Nama usaha / kode…" class="input w-56 pl-9">
            </div>
        </form>
    </div>

    <div class="card mt-6 overflow-hidden">
        @if ($virtualOffices->isEmpty())
            <x-empty-state icon="building" title="Belum ada pengajuan virtual office" />
        @else
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead><tr><th>Usaha</th><th>Pemohon</th><th>Paket</th><th>Masa aktif</th><th>Biaya</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($virtualOffices as $virtualOffice)
                            <tr>
                                <td><a href="{{ route('admin.virtual-offices.show', $virtualOffice) }}" class="font-semibold text-navy-900 hover:text-brick-600">{{ $virtualOffice->business_name }}</a><p class="font-mono text-xs text-navy-400">{{ $virtualOffice->registration_code }}</p></td>
                                <td class="text-sm">{{ $virtualOffice->user->name }}</td>
                                <td class="text-sm">{{ $virtualOffice->planLabel() }} · {{ $virtualOffice->duration_months }} bln</td>
                                <td class="whitespace-nowrap text-sm">{{ $virtualOffice->start_date ? $virtualOffice->start_date->locale('id')->isoFormat('D MMM Y').' – '.$virtualOffice->end_date->locale('id')->isoFormat('D MMM Y') : '—' }}</td>
                                <td class="whitespace-nowrap"><p class="font-semibold text-navy-900">@rupiah($virtualOffice->total_price)</p><span class="{{ $virtualOffice->paymentBadge() }} mt-1">{{ $virtualOffice->paymentStatusLabel() }}</span></td>
                                <td><span class="{{ $virtualOffice->statusBadge() }}">{{ $virtualOffice->statusLabel() }}</span></td>
                                <td class="text-right"><a href="{{ route('admin.virtual-offices.show', $virtualOffice) }}" class="btn btn-outline btn-sm">Tinjau</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    <div class="mt-6">{{ $virtualOffices->links() }}</div>
@endsection
