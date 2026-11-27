@extends('layouts.admin')

@section('title', 'Kamar')
@section('page-title', 'Kamar rumah singgah')
@section('breadcrumb', 'Rumah Singgah & Pelayanan Anggota')

@section('actions')
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" class="h-4 w-4" /> Tambah Kamar</a>
@endsection

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <x-filter-tabs :options="\App\Models\Room::STATUS_LABELS" />
        <x-filter-tabs :options="\App\Models\Room::TYPES" param="type" all-label="Semua tipe" />
    </div>

    @if ($rooms->isEmpty())
        <div class="card mt-6">
            <x-empty-state icon="home" title="Belum ada kamar" description="Tambahkan kamar agar member dapat mulai memesan.">
                <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary btn-sm">Tambah kamar</a>
            </x-empty-state>
        </div>
    @else
        <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($rooms as $room)
                <a href="{{ route('admin.rooms.show', $room) }}" class="group card overflow-hidden transition hover:-translate-y-0.5 hover:shadow-lift {{ $room->is_active ? '' : 'opacity-60' }}">
                    <div class="flex items-center justify-between bg-navy-900 px-5 py-4 text-white">
                        <span class="font-mono text-lg font-extrabold">{{ $room->room_number }}</span>
                        <span class="{{ $room->statusBadge() }}">{{ $room->statusLabel() }}</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-navy-900 group-hover:text-brick-600">{{ $room->name }}</h3>
                        <p class="text-sm text-navy-400">{{ $room->typeLabel() }} · Lantai {{ $room->floor }}{{ $room->is_active ? '' : ' · Nonaktif' }}</p>
                        <div class="mt-4">
                            <div class="flex justify-between text-xs font-semibold text-navy-500"><span>Terisi</span><span>{{ $room->guests_count }}/{{ $room->capacity }}</span></div>
                            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-cream-200"><div class="h-full rounded-full bg-brick-500" style="width: {{ min(100, $room->guests_count / max(1, $room->capacity) * 100) }}%"></div></div>
                        </div>
                        <p class="mt-4 text-sm font-bold text-navy-900">@rupiah($room->price_per_night)<span class="font-medium text-navy-400">/malam</span> · @rupiah($room->price_per_month)<span class="font-medium text-navy-400">/bln</span></p>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-6">{{ $rooms->links() }}</div>
    @endif
@endsection
