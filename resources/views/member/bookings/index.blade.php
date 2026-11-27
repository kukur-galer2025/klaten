@extends('layouts.member')

@section('title', 'Booking Rumah Singgah')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="eyebrow">Rumah Singgah</p>
            <h1 class="heading-lg mt-1">Booking saya</h1>
        </div>
        <a href="{{ route('member.bookings.create') }}" class="btn btn-accent"><x-icon name="plus" class="h-4 w-4" /> Pesan Kamar</a>
    </div>

    <x-filter-tabs :options="\App\Models\Booking::STATUS_LABELS" class="mt-6 w-fit max-w-full" />

    <div class="card mt-6 overflow-hidden">
        @if ($bookings->isEmpty())
            <x-empty-state icon="home" title="Belum ada booking" description="Ajukan booking untuk kebutuhan kerja, kesehatan, pendidikan, atau kegiatan sosial.">
                <a href="{{ route('member.bookings.create') }}" class="btn btn-primary btn-sm">Pesan kamar</a>
            </x-empty-state>
        @else
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr><th>Kode</th><th>Kamar</th><th>Tanggal</th><th>Biaya</th><th>Status</th><th>Pembayaran</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td class="font-mono text-xs font-semibold text-navy-500">{{ $booking->booking_code }}</td>
                                <td><p class="font-semibold text-navy-900">{{ $booking->room->name }}</p><p class="text-xs text-navy-400">{{ $booking->purposeLabel() }}</p></td>
                                <td class="whitespace-nowrap">{{ $booking->check_in->locale('id')->isoFormat('D MMM') }} – {{ $booking->check_out->locale('id')->isoFormat('D MMM Y') }}<p class="text-xs text-navy-400">{{ $booking->durationLabel() }}</p></td>
                                <td class="whitespace-nowrap font-semibold text-navy-900">@rupiah($booking->total_price)</td>
                                <td><span class="{{ $booking->statusBadge() }}">{{ $booking->statusLabel() }}</span></td>
                                <td><span class="{{ $booking->paymentBadge() }}">{{ $booking->paymentStatusLabel() }}</span></td>
                                <td class="text-right"><a href="{{ route('member.bookings.show', $booking) }}" class="btn btn-ghost btn-sm">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-6">{{ $bookings->links() }}</div>
@endsection
