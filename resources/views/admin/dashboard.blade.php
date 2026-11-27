@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Selamat datang, '.\Illuminate\Support\Str::before(auth()->user()->name, ' '))
@section('breadcrumb', auth()->user()->roleLabel())

@section('content')
    @php
        $user = auth()->user();
        $visibleTasks = collect($tasks)->filter(fn ($task) => $user->canAccess($task['division']));
        $net = $stats['monthly_income'] - $stats['monthly_expense'];
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Member aktif" :value="number_format($stats['active_members'], 0, ',', '.')" icon="users" tone="navy" />
        <x-stat-card label="Penghuni saat ini" :value="$stats['guests_in_house'].' / '.$stats['total_beds']" hint="tamu check-in / total kapasitas" icon="home" tone="brick" />
        <x-stat-card label="Virtual office aktif" :value="$stats['active_vo']" :hint="$stats['coworking_today'].' reservasi coworking hari ini'" icon="building" tone="gold" />
        <x-stat-card label="Arus kas bulan ini" :value="($net < 0 ? '−' : '').'Rp'.number_format(abs($net), 0, ',', '.')" :hint="'Masuk Rp'.number_format($stats['monthly_income'], 0, ',', '.').' · Keluar Rp'.number_format($stats['monthly_expense'], 0, ',', '.')" icon="cash" tone="sage" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        {{-- Perlu tindakan --}}
        <div class="card xl:col-span-2">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Perlu tindakan</h2>
                    <p class="muted">Antrean pekerjaan sesuai divisi Anda</p>
                </div>
            </div>
            <div class="grid gap-3 p-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($visibleTasks as $task)
                    <a href="{{ $task['route'] }}" class="group flex items-center gap-3 rounded-2xl border p-4 transition {{ $task['count'] > 0 ? 'border-gold-200 bg-gold-50 hover:border-gold-300' : 'border-navy-100 bg-cream-50 hover:bg-white' }}">
                        <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl {{ $task['count'] > 0 ? 'bg-gold-400 text-navy-950' : 'bg-white text-navy-300' }}"><x-icon :name="$task['icon']" class="h-5 w-5" /></span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-2xl font-extrabold leading-none {{ $task['count'] > 0 ? 'text-navy-900' : 'text-navy-300' }}">{{ $task['count'] }}</span>
                            <span class="mt-1 block text-xs font-semibold leading-snug text-navy-500">{{ $task['label'] }}</span>
                        </span>
                        <x-icon name="chevron-right" class="h-4 w-4 text-navy-300 transition group-hover:translate-x-0.5" />
                    </a>
                @empty
                    <p class="text-sm text-navy-400">Peran Anda bersifat pengawasan — gunakan menu laporan untuk memantau kinerja.</p>
                @endforelse
            </div>
        </div>

        {{-- Saldo dana --}}
        <div class="relative overflow-hidden rounded-2xl bg-navy-900 p-6 text-white shadow-soft">
            <x-rings class="-right-40 -top-40 h-[440px] w-[440px] text-white" />
            <div class="relative flex items-center justify-between">
                <h2 class="font-bold">Saldo per kategori dana</h2>
                @if ($user->canAccess('pengawasan'))
                    <a href="{{ route('admin.financial.report') }}" class="text-xs font-semibold text-gold-400 hover:text-gold-300">Laporan →</a>
                @endif
            </div>
            <div class="relative mt-5 space-y-3">
                @foreach ($fundBalances as $fund)
                    <div class="flex items-center justify-between rounded-xl bg-white/5 px-4 py-3">
                        <span class="flex items-center gap-2 text-sm text-navy-200"><span class="h-2 w-2 rounded-full {{ ['bg-brick-400', 'bg-gold-400', 'bg-sage-400', 'bg-navy-300'][$loop->index] }}"></span>{{ $fund['label'] }}</span>
                        <span class="font-bold {{ $fund['balance'] < 0 ? 'text-brick-300' : '' }}">@rupiah($fund['balance'])</span>
                    </div>
                @endforeach
            </div>
            <p class="relative mt-4 text-xs text-navy-400">Hanya transaksi yang sudah disetujui. Dana dicatat terpisah sesuai prinsip pemisahan dana.</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        {{-- Target --}}
        <div class="card xl:col-span-1">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Target aspirasional 5 tahun</h2>
                    <p class="muted">Ukuran keberhasilan & dampak</p>
                </div>
            </div>
            <div class="card-body space-y-5">
                @foreach ($impact as $item)
                    @php $percent = min(100, $item['value'] / max(1, $item['target']) * 100); @endphp
                    <div>
                        <div class="flex items-baseline justify-between gap-3 text-sm">
                            <span class="font-medium text-navy-600">{{ $item['label'] }}</span>
                            <span class="whitespace-nowrap text-navy-400"><span class="font-extrabold text-navy-900">{{ number_format($item['value'], 0, ',', '.') }}</span>/{{ number_format($item['target'], 0, ',', '.') }}</span>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-cream-200">
                            <div class="h-full rounded-full {{ $item['color'] }}" style="width: {{ max(1.5, $percent) }}%"></div>
                        </div>
                    </div>
                @endforeach

                <div class="rounded-2xl bg-cream-100 p-4">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-bold text-navy-800">Jejaring aktif</p>
                        @if ($user->canAccess('jejaring'))
                            <a href="{{ route('admin.network.index') }}" class="text-xs font-semibold text-brick-600">Kelola →</a>
                        @endif
                    </div>
                    <div class="mt-3 grid grid-cols-4 gap-2 text-center">
                        @foreach ([['Mentor', $network['mentor'], 'text-sage-600'], ['Relawan', $network['relawan'], 'text-brick-500'], ['Mitra', $network['mitra'], 'text-gold-600'], ['Alumni', $network['alumni'], 'text-navy-900']] as [$label, $value, $color])
                            <div class="rounded-xl bg-white py-2">
                                <p class="text-lg font-extrabold {{ $color }}">{{ $value }}</p>
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-navy-400">{{ $label }}</p>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-2 text-xs text-navy-400">{{ number_format($network['hours'], 1, ',', '.') }} jam kontribusi tercatat</p>
                </div>
            </div>
        </div>

        {{-- Booking terbaru --}}
        <div class="card xl:col-span-2">
            <div class="card-header">
                <h2 class="card-title">Booking terbaru</h2>
                @if ($user->canAccess('singgah'))
                    <a href="{{ route('admin.bookings.index') }}" class="text-sm font-semibold text-brick-600">Semua booking</a>
                @endif
            </div>
            @if ($recentBookings->isEmpty())
                <x-empty-state icon="calendar" title="Belum ada booking" />
            @else
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead><tr><th>Tamu</th><th>Kamar</th><th>Tanggal</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach ($recentBookings as $booking)
                                <tr>
                                    <td>
                                        @if ($user->canAccess('singgah'))
                                            <a href="{{ route('admin.bookings.show', $booking) }}" class="font-semibold text-navy-900 hover:text-brick-600">{{ $booking->user->name }}</a>
                                        @else
                                            <span class="font-semibold text-navy-900">{{ $booking->user->name }}</span>
                                        @endif
                                        <p class="font-mono text-xs text-navy-400">{{ $booking->booking_code }}</p>
                                    </td>
                                    <td>{{ $booking->room->name }}</td>
                                    <td class="whitespace-nowrap text-sm">{{ $booking->check_in->locale('id')->isoFormat('D MMM') }} – {{ $booking->check_out->locale('id')->isoFormat('D MMM') }}</td>
                                    <td><span class="{{ $booking->statusBadge() }}">{{ $booking->statusLabel() }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Pengaduan aktif</h2>
                @if ($user->canAccess('pelayanan'))
                    <a href="{{ route('admin.complaints.index') }}" class="text-sm font-semibold text-brick-600">Semua</a>
                @endif
            </div>
            @forelse ($recentComplaints as $complaint)
                <div class="flex items-center gap-3 border-t border-navy-100 px-6 py-3.5 first:border-t-0">
                    <span class="{{ $complaint->priorityBadge() }}">{{ $complaint->priorityLabel() }}</span>
                    <div class="min-w-0 flex-1">
                        @if ($user->canAccess('pelayanan'))
                            <a href="{{ route('admin.complaints.show', $complaint) }}" class="block truncate text-sm font-semibold text-navy-800 hover:text-brick-600">{{ $complaint->subject }}</a>
                        @else
                            <p class="truncate text-sm font-semibold text-navy-800">{{ $complaint->subject }}</p>
                        @endif
                        <p class="text-xs text-navy-400">{{ $complaint->reporter_name }} · {{ $complaint->created_at->locale('id')->diffForHumans() }}</p>
                    </div>
                    <span class="{{ $complaint->statusBadge() }}">{{ $complaint->statusLabel() }}</span>
                </div>
            @empty
                <x-empty-state icon="check-circle" title="Tidak ada pengaduan aktif" description="Semua pengaduan sudah ditangani." />
            @endforelse
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Bootcamp mendatang</h2>
                @if ($user->canAccess('bootcamp'))
                    <a href="{{ route('admin.bootcamps.index') }}" class="text-sm font-semibold text-brick-600">Kelola</a>
                @endif
            </div>
            @forelse ($upcomingBootcamps as $bootcamp)
                <div class="flex items-center gap-4 border-t border-navy-100 px-6 py-4 first:border-t-0">
                    <div class="w-12 rounded-xl bg-sage-50 py-1.5 text-center">
                        <p class="text-[10px] font-bold uppercase text-sage-600">{{ $bootcamp->start_date->locale('id')->isoFormat('MMM') }}</p>
                        <p class="text-lg font-extrabold leading-none text-navy-900">{{ $bootcamp->start_date->format('d') }}</p>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-navy-800">{{ $bootcamp->title }}</p>
                        <p class="text-xs text-navy-400">{{ $bootcamp->approved_registrations_count }}/{{ $bootcamp->max_participants }} peserta</p>
                    </div>
                    <span class="{{ $bootcamp->statusBadge() }}">{{ $bootcamp->statusLabel() }}</span>
                </div>
            @empty
                <x-empty-state icon="academic" title="Belum ada bootcamp terjadwal" />
            @endforelse
        </div>
    </div>
@endsection
