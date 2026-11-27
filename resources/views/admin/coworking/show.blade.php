@extends('layouts.admin')

@section('title', 'Reservasi '.$reservation->reservation_code)
@section('page-title', 'Reservasi '.$reservation->reservation_code)
@section('breadcrumb', 'Coworking')

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">{{ $reservation->spaceTypeLabel() }}</h2>
                    <span class="{{ $reservation->statusBadge() }}">{{ $reservation->statusLabel() }}</span>
                </div>
                <div class="card-body">
                    <div class="grid gap-4 rounded-2xl bg-cream-100 p-5 sm:grid-cols-3">
                        <div><p class="dl-term">Tanggal</p><p class="mt-1 font-extrabold text-navy-900">{{ $reservation->reservation_date->locale('id')->isoFormat('ddd, D MMM Y') }}</p></div>
                        <div><p class="dl-term">Jam</p><p class="mt-1 font-extrabold text-navy-900">{{ $reservation->timeRange() }}</p></div>
                        <div><p class="dl-term">Peserta</p><p class="mt-1 font-extrabold text-navy-900">{{ $reservation->capacity_needed }} orang</p></div>
                    </div>
                    <dl class="dl-grid mt-6">
                        <div><dt class="dl-term">Pemesan</dt><dd class="dl-detail">{{ $reservation->user->name }} · {{ $reservation->user->email }}</dd></div>
                        <div><dt class="dl-term">Keperluan</dt><dd class="dl-detail">{{ $reservation->purpose ?: '—' }}</dd></div>
                        @if ($reservation->notes)
                            <div class="sm:col-span-2"><dt class="dl-term">Catatan</dt><dd class="dl-detail font-normal">{{ $reservation->notes }}</dd></div>
                        @endif
                    </dl>
                </div>
                <div class="flex flex-wrap gap-2 border-t border-navy-100 px-6 py-4">
                    @if ($reservation->status === 'pending')
                        <form method="POST" action="{{ route('admin.coworking.approve', $reservation) }}">@csrf @method('PATCH')<button class="btn btn-success"><x-icon name="check" class="h-4 w-4" /> Setujui</button></form>
                    @elseif ($reservation->status === 'approved')
                        <form method="POST" action="{{ route('admin.coworking.complete', $reservation) }}">@csrf @method('PATCH')<button class="btn btn-primary">Tandai Selesai</button></form>
                    @endif
                    @if (in_array($reservation->status, ['pending', 'approved'], true))
                        <x-reason-modal :action="route('admin.coworking.reject', $reservation)" label="Tolak" title="Tolak reservasi" />
                    @endif
                </div>
            </div>
        </div>
        <div class="lg:col-span-4">
            @unless (in_array($reservation->status, ['rejected', 'cancelled'], true))
                <x-admin.payment-panel :payable="$reservation" :action="route('admin.coworking.payment', $reservation)" />
            @endunless
        </div>
    </div>
@endsection
