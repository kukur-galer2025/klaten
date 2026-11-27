@extends('layouts.member')

@section('title', 'Virtual Office')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="eyebrow">Layanan Produktif</p>
            <h1 class="heading-lg mt-1">Virtual office saya</h1>
        </div>
        <a href="{{ route('member.virtual-offices.create') }}" class="btn btn-accent"><x-icon name="plus" class="h-4 w-4" /> Ajukan Virtual Office</a>
    </div>

    @if ($virtualOffices->isEmpty())
        <div class="card mt-8">
            <x-empty-state icon="building" title="Belum ada virtual office" description="Dapatkan alamat usaha resmi di Jakarta untuk bisnis Anda.">
                <a href="{{ route('services.vo') }}" class="btn btn-outline btn-sm">Lihat paket</a>
                <a href="{{ route('member.virtual-offices.create') }}" class="btn btn-primary btn-sm">Ajukan sekarang</a>
            </x-empty-state>
        </div>
    @else
        <div class="mt-8 grid gap-5 md:grid-cols-2">
            @foreach ($virtualOffices as $virtualOffice)
                <a href="{{ route('member.virtual-offices.show', $virtualOffice) }}" class="group card card-body transition hover:-translate-y-0.5 hover:shadow-lift">
                    <div class="flex items-start justify-between gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gold-400 text-navy-950"><x-icon name="building" /></span>
                        <div class="flex flex-wrap justify-end gap-1.5">
                            <span class="{{ $virtualOffice->statusBadge() }}">{{ $virtualOffice->statusLabel() }}</span>
                            <span class="{{ $virtualOffice->paymentBadge() }}">{{ $virtualOffice->paymentStatusLabel() }}</span>
                        </div>
                    </div>
                    <h2 class="mt-5 text-lg font-bold text-navy-900 group-hover:text-brick-600">{{ $virtualOffice->business_name }}</h2>
                    <p class="text-sm text-navy-400">Paket {{ $virtualOffice->planLabel() }} · {{ $virtualOffice->duration_months }} bulan · {{ $virtualOffice->registration_code }}</p>
                    @if ($virtualOffice->start_date)
                        <p class="mt-4 flex items-center gap-2 text-sm text-navy-600"><x-icon name="calendar" class="h-4 w-4 text-gold-600" /> {{ $virtualOffice->start_date->locale('id')->isoFormat('D MMM Y') }} – {{ $virtualOffice->end_date->locale('id')->isoFormat('D MMM Y') }}</p>
                    @endif
                </a>
            @endforeach
        </div>
        <div class="mt-6">{{ $virtualOffices->links() }}</div>
    @endif
@endsection
