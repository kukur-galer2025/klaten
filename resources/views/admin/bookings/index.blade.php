@extends('layouts.admin')

@section('title', 'Booking')
@section('page-title', 'Booking rumah singgah')
@section('breadcrumb', 'Rumah Singgah & Pelayanan Anggota')

@section('content')
    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        <x-filter-tabs :options="\App\Models\Booking::STATUS_LABELS" :counts="$counts" />
        <form method="GET" class="flex gap-2">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <label class="flex items-center gap-2 rounded-xl bg-white px-3 text-sm font-medium text-navy-600 shadow-sm">
                <input type="checkbox" name="payment" value="unpaid" class="checkbox" @checked(request('payment') === 'unpaid') onchange="this.form.submit()"> Belum lunas
            </label>
            <div class="relative">
                <x-icon name="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-navy-300" />
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Kode atau nama tamu…" class="input w-56 pl-9">
            </div>
        </form>
    </div>

    <div class="card mt-6 overflow-hidden">
        @if ($bookings->isEmpty())
            <x-empty-state icon="calendar" title="Tidak ada booking" description="Belum ada booking yang cocok dengan filter." />
        @else
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead><tr><th>Tamu</th><th>Kamar</th><th>Tanggal</th><th>Keperluan</th><th>Biaya</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td><a href="{{ route('admin.bookings.show', $booking) }}" class="font-semibold text-navy-900 hover:text-brick-600">{{ $booking->user->name }}</a><p class="font-mono text-xs text-navy-400">{{ $booking->booking_code }}</p></td>
                                <td class="text-sm">{{ $booking->room->room_number }} · {{ $booking->room->name }}</td>
                                <td class="whitespace-nowrap text-sm">{{ $booking->check_in->locale('id')->isoFormat('D MMM') }} – {{ $booking->check_out->locale('id')->isoFormat('D MMM Y') }}<p class="text-xs text-navy-400">{{ $booking->durationLabel() }}</p></td>
                                <td class="text-sm">{{ $booking->purposeLabel() }}</td>
                                <td class="whitespace-nowrap"><p class="font-semibold text-navy-900">@rupiah($booking->total_price)</p><span class="{{ $booking->paymentBadge() }} mt-1">{{ $booking->paymentStatusLabel() }}</span></td>
                                <td><span class="{{ $booking->statusBadge() }}">{{ $booking->statusLabel() }}</span></td>
                                <td>
                                    <div class="flex justify-end gap-1.5">
                                        @if ($booking->status === 'pending')
                                            <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}">@csrf @method('PATCH')<button class="btn btn-success btn-sm">Setujui</button></form>
                                        @elseif ($booking->status === 'approved')
                                            <form method="POST" action="{{ route('admin.bookings.checkin', $booking) }}">@csrf @method('PATCH')<button class="btn btn-primary btn-sm">Check-in</button></form>
                                        @elseif ($booking->status === 'checked_in')
                                            <form method="POST" action="{{ route('admin.bookings.checkout', $booking) }}">@csrf @method('PATCH')<button class="btn btn-gold btn-sm">Check-out</button></form>
                                        @endif
                                        <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-outline btn-sm">Detail</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    <div class="mt-6">{{ $bookings->links() }}</div>
@endsection
