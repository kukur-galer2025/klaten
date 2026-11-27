@extends('layouts.admin')

@section('title', 'Coworking')
@section('page-title', 'Reservasi coworking')
@section('breadcrumb', 'Virtual Office & Coworking')

@section('content')
    @if ($today->isNotEmpty())
        <div class="mb-6 rounded-2xl bg-navy-900 p-5 text-white">
            <p class="text-xs font-bold uppercase tracking-wider text-gold-400">Jadwal hari ini</p>
            <div class="mt-3 flex gap-3 overflow-x-auto pb-1">
                @foreach ($today as $item)
                    <a href="{{ route('admin.coworking.show', $item) }}" class="min-w-[200px] rounded-xl bg-white/10 px-4 py-3 transition hover:bg-white/15">
                        <p class="text-sm font-bold">{{ $item->timeRange() }}</p>
                        <p class="text-xs text-navy-200">{{ $item->spaceTypeLabel() }} · {{ $item->user->name }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        <x-filter-tabs :options="\App\Models\CoworkingReservation::STATUS_LABELS" :counts="$counts" />
        <form method="GET" class="flex gap-2">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <select name="space" class="input w-auto" onchange="this.form.submit()">
                <option value="">Semua ruang</option>
                @foreach ($spaces as $key => $space)
                    <option value="{{ $key }}" @selected(request('space') === $key)>{{ $space['label'] }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ request('date') }}" class="input w-auto" onchange="this.form.submit()">
        </form>
    </div>

    <div class="card mt-6 overflow-hidden">
        @if ($reservations->isEmpty())
            <x-empty-state icon="desk" title="Tidak ada reservasi" />
        @else
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead><tr><th>Tanggal & jam</th><th>Ruang</th><th>Pemesan</th><th>Biaya</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($reservations as $reservation)
                            <tr>
                                <td class="whitespace-nowrap"><p class="font-semibold text-navy-900">{{ $reservation->reservation_date->locale('id')->isoFormat('ddd, D MMM Y') }}</p><p class="text-xs text-navy-400">{{ $reservation->timeRange() }} · {{ $reservation->duration_hours }} jam</p></td>
                                <td class="text-sm">{{ $reservation->spaceTypeLabel() }}<p class="text-xs text-navy-400">{{ $reservation->capacity_needed }} orang</p></td>
                                <td class="text-sm"><a href="{{ route('admin.coworking.show', $reservation) }}" class="font-semibold text-navy-900 hover:text-brick-600">{{ $reservation->user->name }}</a><p class="font-mono text-xs text-navy-400">{{ $reservation->reservation_code }}</p></td>
                                <td class="whitespace-nowrap"><p class="font-semibold text-navy-900">@rupiah($reservation->total_price)</p><span class="{{ $reservation->paymentBadge() }} mt-1">{{ $reservation->paymentStatusLabel() }}</span></td>
                                <td><span class="{{ $reservation->statusBadge() }}">{{ $reservation->statusLabel() }}</span></td>
                                <td>
                                    <div class="flex justify-end gap-1.5">
                                        @if ($reservation->status === 'pending')
                                            <form method="POST" action="{{ route('admin.coworking.approve', $reservation) }}">@csrf @method('PATCH')<button class="btn btn-success btn-sm">Setujui</button></form>
                                        @elseif ($reservation->status === 'approved')
                                            <form method="POST" action="{{ route('admin.coworking.complete', $reservation) }}">@csrf @method('PATCH')<button class="btn btn-primary btn-sm">Selesai</button></form>
                                        @endif
                                        <a href="{{ route('admin.coworking.show', $reservation) }}" class="btn btn-outline btn-sm">Detail</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    <div class="mt-6">{{ $reservations->links() }}</div>
@endsection
