@extends('layouts.member')

@section('title', 'Reservasi '.$reservation->reservation_code)

@section('content')
    <a href="{{ route('member.coworking.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-400 hover:text-navy-900"><x-icon name="arrow-left" class="h-4 w-4" /> Reservasi saya</a>

    <div class="mt-3 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="font-mono text-sm font-semibold text-navy-400">{{ $reservation->reservation_code }}</p>
            <h1 class="heading-lg mt-1">{{ $reservation->spaceTypeLabel() }}</h1>
        </div>
        <span class="{{ $reservation->statusBadge() }} self-start text-sm sm:self-auto">{{ $reservation->statusLabel() }}</span>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-7">
            @if ($reservation->status === 'rejected' && $reservation->notes)
                <div class="flex items-start gap-3 rounded-2xl border border-brick-200 bg-brick-50 p-5 text-sm text-brick-800">
                    <x-icon name="x-circle" class="h-5 w-5 flex-shrink-0" />
                    <div><p class="font-bold">Reservasi ditolak</p><p class="mt-1">{{ $reservation->notes }}</p></div>
                </div>
            @endif

            <div class="card card-body">
                <div class="flex items-center gap-5 rounded-2xl bg-cream-100 p-5">
                    <div class="w-16 rounded-xl bg-white py-2 text-center shadow-sm">
                        <p class="text-xs font-bold uppercase text-brick-500">{{ $reservation->reservation_date->locale('id')->isoFormat('MMM') }}</p>
                        <p class="text-2xl font-extrabold leading-none text-navy-900">{{ $reservation->reservation_date->format('d') }}</p>
                    </div>
                    <div>
                        <p class="text-lg font-extrabold text-navy-900">{{ $reservation->reservation_date->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
                        <p class="text-sm text-navy-500">{{ $reservation->timeRange() }} WIB · {{ $reservation->duration_hours }} jam</p>
                    </div>
                </div>
                <dl class="dl-grid mt-6">
                    <div><dt class="dl-term">Jumlah orang</dt><dd class="dl-detail">{{ $reservation->capacity_needed }} orang</dd></div>
                    <div><dt class="dl-term">Keperluan</dt><dd class="dl-detail">{{ $reservation->purpose ?: '—' }}</dd></div>
                    @if ($reservation->notes && $reservation->status !== 'rejected')
                        <div class="sm:col-span-2"><dt class="dl-term">Catatan</dt><dd class="dl-detail font-normal">{{ $reservation->notes }}</dd></div>
                    @endif
                </dl>
            </div>

            @if ($reservation->isCancellable())
                <form method="POST" action="{{ route('member.coworking.cancel', $reservation) }}" onsubmit="return confirm('Batalkan reservasi ini?')">
                    @csrf @method('PATCH')
                    <button class="btn btn-danger"><x-icon name="x" class="h-4 w-4" /> Batalkan Reservasi</button>
                </form>
            @endif
        </div>

        <div class="lg:col-span-5">
            <x-payment-panel :payable="$reservation" :action="route('member.coworking.payment', $reservation)"
                             :can-pay="in_array($reservation->status, ['approved', 'completed'], true)"
                             :locked-message="in_array($reservation->status, ['rejected', 'cancelled'], true) ? 'Tidak ada tagihan untuk reservasi ini.' : 'Pembayaran dibuka setelah reservasi disetujui pengurus.'" />
        </div>
    </div>
@endsection
