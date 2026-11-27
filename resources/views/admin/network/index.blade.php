@extends('layouts.admin')

@section('title', 'Jejaring')
@section('page-title', 'Mentor, relawan & mitra')
@section('breadcrumb', 'Jejaring & Kemitraan')

@section('actions')
    <a href="{{ route('admin.network.create', ['type' => request('type')]) }}" class="btn btn-primary btn-sm"><x-icon name="plus" class="h-4 w-4" /> Tambah</a>
@endsection

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <x-stat-card label="Mentor aktif" :value="$activeByType['mentor'] ?? 0" icon="bulb" tone="sage" :href="route('admin.network.index', ['type' => 'mentor', 'status' => 'active'])" />
        <x-stat-card label="Relawan aktif" :value="$activeByType['relawan'] ?? 0" icon="heart" tone="brick" :href="route('admin.network.index', ['type' => 'relawan', 'status' => 'active'])" />
        <x-stat-card label="Mitra aktif" :value="$activeByType['mitra'] ?? 0" icon="briefcase" tone="gold" :href="route('admin.network.index', ['type' => 'mitra', 'status' => 'active'])" />
        <x-stat-card label="Alumni bootcamp" :value="$alumni" icon="academic" tone="navy" />
        <x-stat-card label="Jam kontribusi" :value="number_format($totalHours, 1, ',', '.')" icon="clock" tone="navy" />
    </div>

    <div class="mt-6 flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        <div class="flex flex-wrap gap-3">
            <x-filter-tabs :options="collect(\App\Models\NetworkProfile::TYPES)->map(fn ($type) => $type['label'])->all()" param="type" all-label="Semua jenis" />
            <x-filter-tabs :options="\App\Models\NetworkProfile::STATUS_LABELS" :counts="$statusCounts" />
        </div>
        <form method="GET" class="relative">
            <input type="hidden" name="type" value="{{ request('type') }}">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <x-icon name="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-navy-300" />
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Nama, instansi, keahlian…" class="input w-64 pl-9">
        </form>
    </div>

    <div class="card mt-6 overflow-hidden">
        @if ($profiles->isEmpty())
            <x-empty-state icon="link" title="Belum ada data jejaring" description="Pendaftaran dari halaman Jejaring publik akan muncul di sini.">
                <a href="{{ route('admin.network.create') }}" class="btn btn-primary btn-sm">Tambah manual</a>
            </x-empty-state>
        @else
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead><tr><th>Nama</th><th>Jenis</th><th>Keahlian / dukungan</th><th class="text-right">Jam</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($profiles as $profile)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <x-network-avatar :profile="$profile" size="h-10 w-10 text-xs" />
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.network.show', $profile) }}" class="font-semibold text-navy-900 hover:text-brick-600">{{ $profile->name }}</a>
                                            <p class="truncate text-xs text-navy-400">{{ $profile->headline() }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="{{ $profile->typeBadge() }}">{{ $profile->typeLabel() }}</span></td>
                                <td class="max-w-xs text-sm">
                                    <p class="truncate">{{ $profile->type === 'mitra' ? $profile->contribution_offer : $profile->expertise }}</p>
                                </td>
                                <td class="whitespace-nowrap text-right font-semibold text-navy-900">{{ number_format((float) $profile->contributions_sum_hours, 1, ',', '.') }}</td>
                                <td>
                                    <span class="{{ $profile->statusBadge() }}">{{ $profile->statusLabel() }}</span>
                                    @if ($profile->status === 'active' && $profile->is_public)
                                        <x-icon name="globe" class="ml-1 inline h-4 w-4 text-sage-500" title="Tampil di website" />
                                    @endif
                                </td>
                                <td>
                                    <div class="flex justify-end gap-1.5">
                                        @if ($profile->status === 'pending')
                                            <form method="POST" action="{{ route('admin.network.verify', $profile) }}">@csrf @method('PATCH')<button class="btn btn-success btn-sm">Terima</button></form>
                                        @endif
                                        <a href="{{ route('admin.network.show', $profile) }}" class="btn btn-outline btn-sm">Detail</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    <div class="mt-6">{{ $profiles->links() }}</div>
@endsection
