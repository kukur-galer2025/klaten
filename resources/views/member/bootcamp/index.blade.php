@extends('layouts.member')

@section('title', 'Bootcamp')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="eyebrow">Tempat Bertumbuh</p>
            <h1 class="heading-lg mt-1">Bootcamp saya</h1>
        </div>
        <a href="{{ route('services.bootcamp') }}" class="btn btn-outline">Jelajahi semua bootcamp <x-icon name="arrow-right" class="h-4 w-4" /></a>
    </div>

    @if ($registrations->isEmpty())
        <div class="card mt-8">
            <x-empty-state icon="academic" title="Belum mengikuti bootcamp" description="Ikuti pelatihan praktis dan mentoring untuk mengembangkan usaha dan kompetensi Anda." />
        </div>
    @else
        <div class="mt-8 space-y-5">
            @foreach ($registrations as $registration)
                <div class="card overflow-hidden" x-data="{ open: {{ $registration->awaitsPayment() && $registration->status === 'approved' ? 'true' : 'false' }} }">
                    <div class="flex flex-wrap items-center gap-5 p-6">
                        <span class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-2xl bg-sage-500 text-white"><x-icon name="academic" class="h-6 w-6" /></span>
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('bootcamp.detail', $registration->bootcamp->slug) }}" class="text-lg font-bold text-navy-900 hover:text-brick-600">{{ $registration->bootcamp->title }}</a>
                            <p class="text-sm text-navy-400">{{ $registration->bootcamp->scheduleLabel() }} · {{ $registration->bootcamp->formatLabel() }} · {{ $registration->registration_code }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="{{ $registration->statusBadge() }}">{{ $registration->statusLabel() }}</span>
                            <span class="{{ $registration->paymentBadge() }}">{{ $registration->paymentStatusLabel() }}</span>
                            @if ($registration->payableAmount() > 0 && in_array($registration->status, ['approved', 'attended', 'completed'], true))
                                <button @click="open = !open" class="btn btn-ghost btn-sm">Pembayaran <x-icon name="chevron-down" class="h-4 w-4" /></button>
                            @endif
                            @if ($registration->isCancellable())
                                <form method="POST" action="{{ route('member.bootcamp.registration.cancel', $registration) }}" onsubmit="return confirm('Batalkan pendaftaran?')">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-danger btn-sm">Batalkan</button>
                                </form>
                            @endif
                        </div>
                    </div>
                    @if ($registration->bootcamp->meeting_link && in_array($registration->status, ['approved', 'attended'], true))
                        <div class="border-t border-navy-100 bg-sage-50 px-6 py-3 text-sm text-sage-800">
                            Tautan kelas: <a href="{{ $registration->bootcamp->meeting_link }}" target="_blank" rel="noopener" class="font-semibold underline">{{ $registration->bootcamp->meeting_link }}</a>
                        </div>
                    @endif
                    @if ($registration->payableAmount() > 0)
                        <div x-show="open" x-cloak x-transition class="border-t border-navy-100 bg-cream-50 p-6">
                            <x-payment-panel class="mx-auto max-w-lg" :payable="$registration" :action="route('member.bootcamp.registration.payment', $registration)" :can-pay="$registration->status === 'approved'" locked-message="Pembayaran dibuka setelah pendaftaran diterima." />
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if ($openBootcamps->isNotEmpty())
        <div class="mt-12">
            <h2 class="heading-md">Bootcamp terbuka untuk Anda</h2>
            <div class="mt-5 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($openBootcamps as $bootcamp)
                    @include('landing.partials.bootcamp-card', ['bootcamp' => $bootcamp])
                @endforeach
            </div>
        </div>
    @endif
@endsection
