@extends('layouts.admin')

@section('title', 'Buku Kas')
@section('page-title', 'Buku kas')
@section('breadcrumb', 'Keuangan, Fundraising & Partnership')

@section('actions')
    <a href="{{ route('admin.financial.export', request()->query()) }}" class="btn btn-outline btn-sm"><x-icon name="download" class="h-4 w-4" /> Ekspor CSV</a>
    @if (auth()->user()->canAccess('keuangan'))
        <a href="{{ route('admin.financial.create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" class="h-4 w-4" /> Catat Transaksi</a>
    @endif
@endsection

@section('content')
    {{-- Saldo per dana --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($funds as $key => $fund)
            <div class="card-accent {{ ['accent-brick', 'accent-sage', 'accent-navy', 'accent-gold'][$loop->index] }} !p-5 !pt-6">
                <p class="text-xs font-bold uppercase tracking-wider text-navy-300">{{ $fund['label'] }}</p>
                <p class="mt-2 text-2xl font-extrabold {{ $fund['balance'] < 0 ? 'text-brick-600' : 'text-navy-900' }}">@rupiah($fund['balance'])</p>
                <div class="mt-3 flex justify-between text-xs">
                    <span class="text-sage-600">+@rupiah($fund['income'])</span>
                    <span class="text-brick-600">−@rupiah($fund['expense'])</span>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Menunggu persetujuan --}}
    @if ($pendingApprovals->isNotEmpty())
        <div class="card mt-6 border-gold-200">
            <div class="card-header bg-gold-50/60">
                <div>
                    <h2 class="card-title flex items-center gap-2"><x-icon name="shield" class="h-5 w-5 text-gold-700" /> Menunggu persetujuan berlapis</h2>
                    <p class="muted">Disetujui oleh Eksekutif/Super Admin selain pencatat</p>
                </div>
            </div>
            <div class="divide-y divide-navy-100">
                @foreach ($pendingApprovals as $record)
                    <div class="flex flex-wrap items-center gap-4 px-6 py-3.5">
                        <span class="{{ $record->typeBadge() }}">{{ $record->typeLabel() }}</span>
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('admin.financial.show', $record) }}" class="font-semibold text-navy-900 hover:text-brick-600">{{ $record->description }}</a>
                            <p class="text-xs text-navy-400">{{ $record->fundCategoryLabel() }} · dicatat {{ $record->recordedBy?->name }}</p>
                        </div>
                        <span class="font-bold text-navy-900">@rupiah($record->amount)</span>
                        @if ($record->canBeReviewedBy(auth()->user()))
                            <form method="POST" action="{{ route('admin.financial.approve', $record) }}">@csrf @method('PATCH')<button class="btn btn-success btn-sm">Setujui</button></form>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Filter --}}
    <form method="GET" class="mt-6 flex flex-wrap gap-2">
        <select name="type" class="input w-auto" onchange="this.form.submit()">
            <option value="">Semua jenis</option>
            @foreach (\App\Models\FinancialRecord::TYPES as $value => $label)
                <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="fund_category" class="input w-auto" onchange="this.form.submit()">
            <option value="">Semua dana</option>
            @foreach (\App\Models\FinancialRecord::FUND_CATEGORIES as $value => $label)
                <option value="{{ $value }}" @selected(request('fund_category') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="status" class="input w-auto" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach (\App\Models\FinancialRecord::STATUS_LABELS as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="month" class="input w-auto" onchange="this.form.submit()">
            <option value="">Semua bulan</option>
            @foreach (range(1, 12) as $month)
                <option value="{{ $month }}" @selected((int) request('month') === $month)>{{ \Illuminate\Support\Carbon::create(null, $month)->locale('id')->isoFormat('MMMM') }}</option>
            @endforeach
        </select>
        <select name="year" class="input w-auto" onchange="this.form.submit()">
            <option value="">Semua tahun</option>
            @foreach (range(now()->year, now()->year - 4) as $year)
                <option value="{{ $year }}" @selected((int) request('year') === $year)>{{ $year }}</option>
            @endforeach
        </select>
        @if (request()->hasAny(['type', 'fund_category', 'status', 'month', 'year']))
            <a href="{{ route('admin.financial.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    <div class="card mt-4 overflow-hidden">
        @if ($records->isEmpty())
            <x-empty-state icon="cash" title="Belum ada transaksi" description="Transaksi muncul otomatis dari pembayaran & donasi yang dikonfirmasi, atau dicatat manual." />
        @else
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead><tr><th>Tanggal</th><th>Keterangan</th><th>Dana</th><th class="text-right">Nominal</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach ($records as $record)
                            <tr>
                                <td class="whitespace-nowrap text-sm">{{ $record->transaction_date->locale('id')->isoFormat('D MMM Y') }}<p class="font-mono text-xs text-navy-400">{{ $record->record_code }}</p></td>
                                <td>
                                    <a href="{{ route('admin.financial.show', $record) }}" class="font-semibold text-navy-900 hover:text-brick-600">{{ $record->description }}</a>
                                    <p class="text-xs text-navy-400">{{ $record->category }}{{ $record->isAutomatic() ? ' · otomatis' : '' }}</p>
                                </td>
                                <td class="text-sm">{{ $record->fundCategoryLabel() }}</td>
                                <td class="whitespace-nowrap text-right font-bold {{ $record->type === 'income' ? 'text-sage-600' : 'text-brick-600' }}">{{ $record->type === 'income' ? '+' : '−' }}@rupiah($record->amount)</td>
                                <td><span class="{{ $record->statusBadge() }}">{{ $record->statusLabel() }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    <div class="mt-6">{{ $records->links() }}</div>
@endsection
