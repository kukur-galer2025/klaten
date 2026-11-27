@extends('layouts.admin')

@section('title', 'Bootcamp')
@section('page-title', 'Business bootcamp')
@section('breadcrumb', 'Business Development & Innovation')

@section('actions')
    <a href="{{ route('admin.bootcamps.create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" class="h-4 w-4" /> Buat Bootcamp</a>
@endsection

@section('content')
    <x-filter-tabs :options="\App\Models\Bootcamp::STATUS_LABELS" class="w-fit max-w-full" />

    @if ($bootcamps->isEmpty())
        <div class="card mt-6">
            <x-empty-state icon="academic" title="Belum ada bootcamp" description="Rancang pelatihan pertama untuk member Klaten Shelter 89.">
                <a href="{{ route('admin.bootcamps.create') }}" class="btn btn-primary btn-sm">Buat bootcamp</a>
            </x-empty-state>
        </div>
    @else
        <div class="mt-6 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($bootcamps as $bootcamp)
                <a href="{{ route('admin.bootcamps.show', $bootcamp) }}" class="group card flex flex-col p-6 transition hover:-translate-y-0.5 hover:shadow-lift">
                    <div class="flex items-start justify-between gap-3">
                        <div class="w-14 rounded-xl bg-sage-50 py-2 text-center">
                            <p class="text-[10px] font-bold uppercase text-sage-600">{{ $bootcamp->start_date->locale('id')->isoFormat('MMM') }}</p>
                            <p class="text-xl font-extrabold leading-none text-navy-900">{{ $bootcamp->start_date->format('d') }}</p>
                        </div>
                        <span class="{{ $bootcamp->statusBadge() }}">{{ $bootcamp->statusLabel() }}</span>
                    </div>
                    <h3 class="mt-4 text-lg font-bold leading-snug text-navy-900 group-hover:text-brick-600">{{ $bootcamp->title }}</h3>
                    <p class="mt-1 text-sm text-navy-400">{{ $bootcamp->categoryLabel() }} · {{ $bootcamp->formatLabel() }} · {{ $bootcamp->is_free ? 'Gratis' : 'Rp'.number_format($bootcamp->fee, 0, ',', '.') }}</p>
                    <div class="mt-auto pt-5">
                        <div class="flex justify-between text-xs font-semibold text-navy-500">
                            <span>{{ $bootcamp->approved_registrations_count }}/{{ $bootcamp->max_participants }} peserta</span>
                            @if ($bootcamp->pending_count > 0)
                                <span class="text-gold-700">{{ $bootcamp->pending_count }} menunggu seleksi</span>
                            @endif
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-cream-200"><div class="h-full rounded-full bg-sage-500" style="width: {{ min(100, $bootcamp->approved_registrations_count / max(1, $bootcamp->max_participants) * 100) }}%"></div></div>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-6">{{ $bootcamps->links() }}</div>
    @endif
@endsection
