@extends('layouts.admin')

@section('title', 'Member')
@section('page-title', 'Member')
@section('breadcrumb', 'Rumah Singgah & Pelayanan Anggota')

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <x-filter-tabs :options="\App\Models\Member::STATUS_LABELS" :counts="$counts" />
        <form method="GET" class="flex gap-2">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <select name="type" class="input w-auto" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach (\App\Models\Member::MEMBER_TYPES as $value => $label)
                    <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <div class="relative">
                <x-icon name="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-navy-300" />
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Nama, NIK, telepon…" class="input w-56 pl-9">
            </div>
        </form>
    </div>

    <div class="card mt-6 overflow-hidden">
        @if ($members->isEmpty())
            <x-empty-state icon="users" title="Tidak ada member" description="Belum ada data yang cocok dengan filter." />
        @else
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead><tr><th>Member</th><th>Kategori</th><th>Kontak</th><th>Terdaftar</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($members as $member)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-navy-100 text-xs font-bold text-navy-700">{{ mb_strtoupper(mb_substr($member->full_name, 0, 1)) }}</span>
                                        <div>
                                            <a href="{{ route('admin.members.show', $member) }}" class="font-semibold text-navy-900 hover:text-brick-600">{{ $member->full_name }}</a>
                                            <p class="font-mono text-xs text-navy-400">{{ $member->memberNumber() }} · {{ $member->maskedNik() }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-sm">{{ $member->memberTypeLabel() }}</td>
                                <td class="text-sm">{{ $member->phone ?: '—' }}<p class="text-xs text-navy-400">{{ $member->user?->email }}</p></td>
                                <td class="whitespace-nowrap text-sm">{{ $member->created_at->locale('id')->isoFormat('D MMM Y') }}</td>
                                <td><span class="{{ $member->statusBadge() }}">{{ $member->statusLabel() }}</span></td>
                                <td>
                                    <div class="flex justify-end gap-1.5">
                                        @if ($member->status === 'pending')
                                            <form method="POST" action="{{ route('admin.members.verify', $member) }}">
                                                @csrf @method('PATCH')
                                                <button class="btn btn-success btn-sm"><x-icon name="check" class="h-3.5 w-3.5" /> Verifikasi</button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.members.show', $member) }}" class="btn btn-outline btn-sm">Detail</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    <div class="mt-6">{{ $members->links() }}</div>
@endsection
