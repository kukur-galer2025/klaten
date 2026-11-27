@extends('layouts.admin')

@section('title', 'Booking '.$booking->booking_code)
@section('page-title', 'Booking '.$booking->booking_code)
@section('breadcrumb', 'Booking')

@section('content')
    @php $member = $booking->user->member; @endphp

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Detail booking</h2>
                    <span class="{{ $booking->statusBadge() }}">{{ $booking->statusLabel() }}</span>
                </div>
                <div class="card-body">
                    <div class="grid gap-4 rounded-2xl bg-cream-100 p-5 sm:grid-cols-3">
                        <div><p class="dl-term">Check-in</p><p class="mt-1 font-extrabold text-navy-900">{{ $booking->check_in->locale('id')->isoFormat('ddd, D MMM Y') }}</p></div>
                        <div><p class="dl-term">Check-out</p><p class="mt-1 font-extrabold text-navy-900">{{ $booking->check_out->locale('id')->isoFormat('ddd, D MMM Y') }}</p></div>
                        <div><p class="dl-term">Durasi</p><p class="mt-1 font-extrabold text-navy-900">{{ $booking->durationLabel() }}</p></div>
                    </div>
                    <dl class="dl-grid mt-6">
                        <div><dt class="dl-term">Kamar</dt><dd class="dl-detail"><a href="{{ route('admin.rooms.show', $booking->room) }}" class="hover:text-brick-600">{{ $booking->room->room_number }} · {{ $booking->room->name }}</a></dd></div>
                        <div><dt class="dl-term">Keperluan</dt><dd class="dl-detail">{{ $booking->purposeLabel() }}</dd></div>
                        <div><dt class="dl-term">Diajukan</dt><dd class="dl-detail">{{ $booking->created_at->locale('id')->isoFormat('D MMM Y, HH:mm') }}</dd></div>
                        <div><dt class="dl-term">Disetujui</dt><dd class="dl-detail">{{ $booking->approvedBy ? $booking->approvedBy->name.' · '.$booking->approved_at->locale('id')->isoFormat('D MMM Y') : '—' }}</dd></div>
                        @if ($booking->notes)
                            <div class="sm:col-span-2"><dt class="dl-term">Catatan tamu</dt><dd class="dl-detail whitespace-pre-line font-normal">{{ $booking->notes }}</dd></div>
                        @endif
                        @if ($booking->rejection_reason)
                            <div class="sm:col-span-2"><dt class="dl-term">Alasan penolakan</dt><dd class="dl-detail font-normal text-brick-700">{{ $booking->rejection_reason }}</dd></div>
                        @endif
                    </dl>
                </div>
                <div class="flex flex-wrap gap-2 border-t border-navy-100 px-6 py-4">
                    @if ($booking->status === 'pending')
                        <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}">@csrf @method('PATCH')<button class="btn btn-success"><x-icon name="check" class="h-4 w-4" /> Setujui</button></form>
                    @elseif ($booking->status === 'approved')
                        <form method="POST" action="{{ route('admin.bookings.checkin', $booking) }}">@csrf @method('PATCH')<button class="btn btn-primary"><x-icon name="key" class="h-4 w-4" /> Check-in</button></form>
                    @elseif ($booking->status === 'checked_in')
                        <form method="POST" action="{{ route('admin.bookings.checkout', $booking) }}">@csrf @method('PATCH')<button class="btn btn-gold"><x-icon name="logout" class="h-4 w-4" /> Check-out</button></form>
                    @endif
                    @if (in_array($booking->status, ['pending', 'approved'], true))
                        <x-reason-modal :action="route('admin.bookings.reject', $booking)" label="Tolak" title="Tolak booking" />
                    @endif
                </div>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-4">
            <div class="card card-body">
                <h2 class="card-title">Tamu</h2>
                <div class="mt-4 flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-gold-400 text-sm font-extrabold text-navy-950">{{ $booking->user->initials() }}</span>
                    <div>
                        <p class="font-bold text-navy-900">{{ $booking->user->name }}</p>
                        <p class="text-xs text-navy-400">{{ $booking->user->email }}</p>
                    </div>
                </div>
                @if ($member)
                    <dl class="mt-4 space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-navy-400">No. member</dt><dd class="font-mono font-semibold">{{ $member->memberNumber() }}</dd></div>
                        <div class="flex justify-between"><dt class="text-navy-400">Telepon</dt><dd class="font-semibold">{{ $member->phone }}</dd></div>
                        <div class="flex justify-between"><dt class="text-navy-400">Status</dt><dd><span class="{{ $member->statusBadge() }}">{{ $member->statusLabel() }}</span></dd></div>
                    </dl>
                    <a href="{{ route('admin.members.show', $member) }}" class="btn btn-outline btn-sm mt-4 w-full">Profil member</a>
                @endif
            </div>

            @unless (in_array($booking->status, ['rejected', 'cancelled'], true))
                <x-admin.payment-panel :payable="$booking" :action="route('admin.bookings.payment', $booking)" fund-label="Dana Sosial" waive-label="Subsidi Penuh" />
            @endunless
        </div>
    </div>
@endsection
