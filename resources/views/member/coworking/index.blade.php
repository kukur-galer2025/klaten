@extends('layouts.member')

@section('title', 'Coworking')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="eyebrow">Layanan Produktif</p>
            <h1 class="heading-lg mt-1">Reservasi coworking</h1>
        </div>
        <a href="{{ route('member.coworking.create') }}" class="btn btn-accent"><x-icon name="plus" class="h-4 w-4" /> Reservasi Baru</a>
    </div>

    <div class="card mt-8 overflow-hidden">
        @if ($reservations->isEmpty())
            <x-empty-state icon="desk" title="Belum ada reservasi" description="Pesan meja atau ruang rapat untuk bekerja dan berkolaborasi.">
                <a href="{{ route('member.coworking.create') }}" class="btn btn-primary btn-sm">Reservasi sekarang</a>
            </x-empty-state>
        @else
            <ul class="divide-y divide-navy-100">
                @foreach ($reservations as $reservation)
                    <li>
                        <a href="{{ route('member.coworking.show', $reservation) }}" class="flex flex-wrap items-center gap-4 px-6 py-4 transition hover:bg-cream-50">
                            <div class="w-14 rounded-xl bg-cream-100 py-2 text-center">
                                <p class="text-[10px] font-bold uppercase text-brick-500">{{ $reservation->reservation_date->locale('id')->isoFormat('MMM') }}</p>
                                <p class="text-xl font-extrabold leading-none text-navy-900">{{ $reservation->reservation_date->format('d') }}</p>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-navy-900">{{ $reservation->spaceTypeLabel() }}</p>
                                <p class="text-sm text-navy-400">{{ $reservation->timeRange() }} · {{ $reservation->capacity_needed }} orang · {{ $reservation->reservation_code }}</p>
                            </div>
                            <p class="font-bold text-navy-900">@rupiah($reservation->total_price)</p>
                            <div class="flex gap-1.5">
                                <span class="{{ $reservation->statusBadge() }}">{{ $reservation->statusLabel() }}</span>
                                <span class="{{ $reservation->paymentBadge() }}">{{ $reservation->paymentStatusLabel() }}</span>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    <div class="mt-6">{{ $reservations->links() }}</div>
@endsection
