@extends('layouts.member')

@section('title', 'Booking '.$booking->booking_code)

@section('content')
    <a href="{{ route('member.bookings.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-400 hover:text-navy-900"><x-icon name="arrow-left" class="h-4 w-4" /> Booking saya</a>

    <div class="mt-3 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="font-mono text-sm font-semibold text-navy-400">{{ $booking->booking_code }}</p>
            <h1 class="heading-lg mt-1">{{ $booking->room->name }}</h1>
        </div>
        <span class="{{ $booking->statusBadge() }} self-start text-sm sm:self-auto">{{ $booking->statusLabel() }}</span>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-7">
            @if ($booking->status === 'rejected' && $booking->rejection_reason)
                <div class="flex items-start gap-3 rounded-2xl border border-brick-200 bg-brick-50 p-5 text-sm text-brick-800">
                    <x-icon name="x-circle" class="h-5 w-5 flex-shrink-0" />
                    <div><p class="font-bold">Booking ditolak</p><p class="mt-1">{{ $booking->rejection_reason }}</p></div>
                </div>
            @endif

            <div class="card card-body">
                <div class="grid grid-cols-2 gap-4 rounded-2xl bg-cream-100 p-5">
                    <div>
                        <p class="dl-term">Check-in</p>
                        <p class="mt-1 text-lg font-extrabold text-navy-900">{{ $booking->check_in->locale('id')->isoFormat('ddd, D MMM Y') }}</p>
                        <p class="text-xs text-navy-400">mulai 14.00 WIB</p>
                    </div>
                    <div>
                        <p class="dl-term">Check-out</p>
                        <p class="mt-1 text-lg font-extrabold text-navy-900">{{ $booking->check_out->locale('id')->isoFormat('ddd, D MMM Y') }}</p>
                        <p class="text-xs text-navy-400">paling lambat 12.00 WIB</p>
                    </div>
                </div>
                <dl class="dl-grid mt-6">
                    <div><dt class="dl-term">Kamar</dt><dd class="dl-detail">{{ $booking->room->room_number }} · {{ $booking->room->typeLabel() }}</dd></div>
                    <div><dt class="dl-term">Durasi</dt><dd class="dl-detail">{{ $booking->durationLabel() }}</dd></div>
                    <div><dt class="dl-term">Keperluan</dt><dd class="dl-detail">{{ $booking->purposeLabel() }}</dd></div>
                    <div><dt class="dl-term">Diajukan</dt><dd class="dl-detail">{{ $booking->created_at->locale('id')->isoFormat('D MMM Y, HH:mm') }}</dd></div>
                    @if ($booking->approvedBy)
                        <div><dt class="dl-term">Disetujui oleh</dt><dd class="dl-detail">{{ $booking->approvedBy->name }}</dd></div>
                    @endif
                    @if ($booking->notes)
                        <div class="sm:col-span-2"><dt class="dl-term">Catatan</dt><dd class="dl-detail whitespace-pre-line font-normal">{{ $booking->notes }}</dd></div>
                    @endif
                </dl>
            </div>

            @if ($booking->isCancellable())
                <form method="POST" action="{{ route('member.bookings.cancel', $booking) }}" onsubmit="return confirm('Batalkan booking ini?')">
                    @csrf @method('PATCH')
                    <button class="btn btn-danger"><x-icon name="x" class="h-4 w-4" /> Batalkan Booking</button>
                </form>
            @endif
        </div>

        <div class="lg:col-span-5">
            <x-payment-panel :payable="$booking" :action="route('member.bookings.payment', $booking)"
                             :can-pay="in_array($booking->status, ['approved', 'checked_in', 'checked_out'], true)"
                             :locked-message="in_array($booking->status, ['rejected', 'cancelled'], true) ? 'Tidak ada tagihan untuk booking ini.' : 'Pembayaran dibuka setelah booking disetujui pengurus.'" />
        </div>
    </div>
@endsection
