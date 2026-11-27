@extends('layouts.admin')

@section('title', 'Donasi & Sponsor')
@section('page-title', 'Donasi & sponsor')
@section('breadcrumb', 'Keuangan, Fundraising & Partnership')

@section('actions')
    @if (auth()->user()->canAccess('keuangan'))
        <a href="{{ route('admin.donations.create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" class="h-4 w-4" /> Catat Donasi Offline</a>
    @endif
@endsection

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total terverifikasi" value="Rp{{ number_format($totalConfirmed, 0, ',', '.') }}" icon="heart" tone="brick" />
        @foreach (\App\Models\Donation::FUND_CATEGORIES as $key => $label)
            @continue($key === 'operasional')
            <x-stat-card :label="\App\Models\FinancialRecord::FUND_CATEGORIES[$key]" :value="'Rp'.number_format($confirmedByFund[$key] ?? 0, 0, ',', '.')" :icon="$key === 'sosial' ? 'home' : 'globe'" :tone="$key === 'sosial' ? 'gold' : 'navy'" />
        @endforeach
        <x-stat-card label="Menunggu verifikasi" :value="$pendingCount" :hint="'Rp'.number_format($pendingAmount, 0, ',', '.')" icon="clock" tone="sage" :href="route('admin.donations.index', ['status' => 'pending'])" />
    </div>

    <div class="mt-6 flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        <x-filter-tabs :options="\App\Models\Donation::STATUS_LABELS" />
        <form method="GET" class="flex gap-2">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <select name="type" class="input w-auto" onchange="this.form.submit()">
                <option value="">Semua jenis</option>
                @foreach (\App\Models\Donation::TYPES as $value => $label)
                    <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="fund" class="input w-auto" onchange="this.form.submit()">
                <option value="">Semua dana</option>
                @foreach (\App\Models\Donation::FUND_CATEGORIES as $value => $label)
                    <option value="{{ $value }}" @selected(request('fund') === $value)>{{ \App\Models\FinancialRecord::FUND_CATEGORIES[$value] }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="card mt-6 overflow-hidden">
        @if ($donations->isEmpty())
            <x-empty-state icon="heart" title="Belum ada donasi" />
        @else
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead><tr><th>Donatur</th><th>Jenis & dana</th><th>Tanggal</th><th class="text-right">Nominal</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($donations as $donation)
                            <tr>
                                <td><a href="{{ route('admin.donations.show', $donation) }}" class="font-semibold text-navy-900 hover:text-brick-600">{{ $donation->donor_name }}</a>@if ($donation->is_anonymous)<span class="badge tone-muted ml-1">Anonim</span>@endif<p class="font-mono text-xs text-navy-400">{{ $donation->donation_code }}</p></td>
                                <td class="text-sm">{{ $donation->typeLabel() }}<p class="text-xs text-navy-400">{{ $donation->fundCategoryLabel() }}</p></td>
                                <td class="whitespace-nowrap text-sm">{{ $donation->donated_at->locale('id')->isoFormat('D MMM Y') }}</td>
                                <td class="whitespace-nowrap text-right font-bold text-navy-900">@rupiah($donation->amount)</td>
                                <td><span class="{{ $donation->statusBadge() }}">{{ $donation->statusLabel() }}</span></td>
                                <td class="text-right">
                                    <div class="flex justify-end gap-1.5">
                                        @if ($donation->status === 'pending' && auth()->user()->canAccess('keuangan'))
                                            <form method="POST" action="{{ route('admin.donations.confirm', $donation) }}" onsubmit="return confirm('Konfirmasi dana sudah diterima?')">@csrf @method('PATCH')<button class="btn btn-success btn-sm">Konfirmasi</button></form>
                                        @endif
                                        <a href="{{ route('admin.donations.show', $donation) }}" class="btn btn-outline btn-sm">Detail</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    <div class="mt-6">{{ $donations->links() }}</div>
@endsection
