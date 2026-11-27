@extends('layouts.admin')

@section('title', $room->name)
@section('page-title', $room->name)
@section('breadcrumb', 'Kamar / '.$room->room_number)

@section('actions')
    <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-outline btn-sm"><x-icon name="pencil" class="h-4 w-4" /> Ubah</a>
    <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" onsubmit="return confirm('Hapus kamar ini?')">
        @csrf @method('DELETE')
        <button class="btn btn-danger btn-sm"><x-icon name="trash" class="h-4 w-4" /> Hapus</button>
    </form>
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <div class="card overflow-hidden">
                @if ($room->photo)
                    <img src="{{ Storage::url($room->photo) }}" alt="{{ $room->name }}" class="h-52 w-full object-cover">
                @else
                    <div class="relative flex h-52 items-center justify-center overflow-hidden bg-navy-900">
                        <x-rings class="h-[460px] w-[460px] text-white" />
                        <span class="relative font-mono text-4xl font-extrabold text-gold-400">{{ $room->room_number }}</span>
                    </div>
                @endif
                <div class="card-body">
                    <div class="flex flex-wrap gap-1.5">
                        <span class="{{ $room->statusBadge() }}">{{ $room->statusLabel() }}</span>
                        <span class="badge {{ $room->is_active ? 'tone-success' : 'tone-muted' }}">{{ $room->is_active ? 'Dapat dipesan' : 'Nonaktif' }}</span>
                    </div>
                    <dl class="mt-5 space-y-3 text-sm">
                        <div class="flex justify-between"><dt class="text-navy-400">Tipe</dt><dd class="font-semibold text-navy-800">{{ $room->typeLabel() }}</dd></div>
                        <div class="flex justify-between"><dt class="text-navy-400">Kapasitas</dt><dd class="font-semibold text-navy-800">{{ $room->capacity }} orang</dd></div>
                        <div class="flex justify-between"><dt class="text-navy-400">Lantai</dt><dd class="font-semibold text-navy-800">{{ $room->floor }}</dd></div>
                        <div class="flex justify-between"><dt class="text-navy-400">Per malam</dt><dd class="font-semibold text-navy-800">@rupiah($room->price_per_night)</dd></div>
                        <div class="flex justify-between"><dt class="text-navy-400">Per bulan</dt><dd class="font-semibold text-navy-800">@rupiah($room->price_per_month)</dd></div>
                    </dl>
                    @if ($room->facilityList())
                        <div class="mt-5 flex flex-wrap gap-1.5">
                            @foreach ($room->facilityList() as $facility)
                                <span class="rounded-full bg-cream-100 px-2.5 py-1 text-xs font-medium text-navy-500">{{ $facility }}</span>
                            @endforeach
                        </div>
                    @endif
                    @if ($room->description)
                        <p class="mt-5 text-sm text-navy-500">{{ $room->description }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="card lg:col-span-8">
            <div class="card-header"><h2 class="card-title">Riwayat booking</h2></div>
            @if ($bookings->isEmpty())
                <x-empty-state icon="calendar" title="Belum ada booking untuk kamar ini" />
            @else
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead><tr><th>Tamu</th><th>Tanggal</th><th>Biaya</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach ($bookings as $booking)
                                <tr>
                                    <td><a href="{{ route('admin.bookings.show', $booking) }}" class="font-semibold text-navy-900 hover:text-brick-600">{{ $booking->user->name }}</a><p class="font-mono text-xs text-navy-400">{{ $booking->booking_code }}</p></td>
                                    <td class="whitespace-nowrap text-sm">{{ $booking->check_in->locale('id')->isoFormat('D MMM') }} – {{ $booking->check_out->locale('id')->isoFormat('D MMM Y') }}</td>
                                    <td class="whitespace-nowrap">@rupiah($booking->total_price)</td>
                                    <td><span class="{{ $booking->statusBadge() }}">{{ $booking->statusLabel() }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-navy-100 px-6 py-4">{{ $bookings->links() }}</div>
            @endif
        </div>
    </div>
@endsection
