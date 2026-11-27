@extends('layouts.admin')

@section('title', 'Laporan Keuangan')
@section('page-title', 'Laporan keuangan '.($month ? \Illuminate\Support\Carbon::create($year, $month)->locale('id')->isoFormat('MMMM Y') : $year))
@section('breadcrumb', 'Transparansi & Pelaporan')

@section('actions')
    <form method="GET" class="flex gap-2">
        <select name="month" class="input w-auto" onchange="this.form.submit()">
            <option value="">Setahun penuh</option>
            @foreach (range(1, 12) as $monthNumber)
                <option value="{{ $monthNumber }}" @selected($month === $monthNumber)>{{ \Illuminate\Support\Carbon::create(null, $monthNumber)->locale('id')->isoFormat('MMMM') }}</option>
            @endforeach
        </select>
        <select name="year" class="input w-auto" onchange="this.form.submit()">
            @foreach ($years as $option)
                <option value="{{ $option }}" @selected($year === $option)>{{ $option }}</option>
            @endforeach
        </select>
    </form>
    <a href="{{ route('admin.financial.export', ['year' => $year, 'month' => $month, 'status' => 'approved']) }}" class="btn btn-outline btn-sm"><x-icon name="download" class="h-4 w-4" /> CSV</a>
    <button onclick="window.print()" class="btn btn-ghost btn-sm"><x-icon name="document" class="h-4 w-4" /> Cetak</button>
@endsection

@section('content')
    @php
        $net = $totalIncome - $totalExpense;
        $maxValue = max(1, collect($byMonth)->flatMap(fn ($row) => [$row['income'], $row['expense']])->max());
    @endphp

    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Pemasukan" :value="'Rp'.number_format($totalIncome, 0, ',', '.')" icon="trending" tone="sage" />
        <x-stat-card label="Pengeluaran" :value="'Rp'.number_format($totalExpense, 0, ',', '.')" icon="cash" tone="brick" />
        <x-stat-card :label="$net >= 0 ? 'Surplus' : 'Defisit'" :value="($net < 0 ? '−' : '').'Rp'.number_format(abs($net), 0, ',', '.')" icon="chart" :tone="$net >= 0 ? 'navy' : 'brick'" hint="Hanya transaksi yang disetujui" />
    </div>

    @unless ($month)
        <div class="card mt-6">
            <div class="card-header">
                <h2 class="card-title">Arus kas bulanan {{ $year }}</h2>
                <div class="flex items-center gap-4 text-xs font-semibold text-navy-500">
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-sage-500"></span> Pemasukan</span>
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-brick-400"></span> Pengeluaran</span>
                </div>
            </div>
            <div class="card-body">
                <div class="flex h-56 items-end gap-2 sm:gap-3">
                    @foreach ($byMonth as $monthNumber => $row)
                        <div class="group relative flex h-full flex-1 flex-col justify-end">
                            <div class="flex h-full items-end justify-center gap-0.5">
                                <div class="w-1/2 max-w-[18px] rounded-t bg-sage-500 transition group-hover:bg-sage-600" style="height: {{ $row['income'] / $maxValue * 100 }}%"></div>
                                <div class="w-1/2 max-w-[18px] rounded-t bg-brick-400 transition group-hover:bg-brick-500" style="height: {{ $row['expense'] / $maxValue * 100 }}%"></div>
                            </div>
                            <p class="mt-2 text-center text-[11px] font-semibold text-navy-400">{{ \Illuminate\Support\Carbon::create(null, $monthNumber)->locale('id')->isoFormat('MMM') }}</p>
                            <div class="pointer-events-none absolute bottom-full left-1/2 z-10 mb-2 hidden w-44 -translate-x-1/2 rounded-xl bg-navy-900 p-3 text-xs text-white shadow-lift group-hover:block">
                                <p class="font-bold">{{ \Illuminate\Support\Carbon::create(null, $monthNumber)->locale('id')->isoFormat('MMMM') }}</p>
                                <p class="mt-1 text-sage-300">+@rupiah($row['income'])</p>
                                <p class="text-brick-300">−@rupiah($row['expense'])</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endunless

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="card overflow-hidden">
            <div class="card-header"><h2 class="card-title">Per kategori dana</h2></div>
            <table class="data-table">
                <thead><tr><th>Dana</th><th class="text-right">Masuk</th><th class="text-right">Keluar</th><th class="text-right">Saldo</th></tr></thead>
                <tbody>
                    @foreach ($funds as $fund)
                        <tr>
                            <td class="font-semibold text-navy-800">{{ $fund['label'] }}</td>
                            <td class="text-right text-sage-600">@rupiah($fund['income'])</td>
                            <td class="text-right text-brick-600">@rupiah($fund['expense'])</td>
                            <td class="text-right font-bold {{ $fund['balance'] < 0 ? 'text-brick-600' : 'text-navy-900' }}">@rupiah($fund['balance'])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card overflow-hidden">
            <div class="card-header"><h2 class="card-title">Per pos anggaran</h2></div>
            @if ($byCategory->isEmpty())
                <x-empty-state icon="chart" title="Belum ada transaksi pada periode ini" />
            @else
                <table class="data-table">
                    <tbody>
                        @foreach ($byCategory as $label => $total)
                            <tr>
                                <td class="text-sm text-navy-700">{{ $label }}</td>
                                <td class="text-right font-semibold text-navy-900">@rupiah($total)</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <p class="mt-6 text-xs text-navy-400">Laporan disusun dari transaksi yang sudah disetujui. Belum memperhitungkan pajak, depresiasi, maupun biaya tak terduga.</p>
@endsection
