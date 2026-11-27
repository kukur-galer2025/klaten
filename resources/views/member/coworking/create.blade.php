@extends('layouts.member')

@section('title', 'Reservasi Coworking')

@section('content')
    @php
        $spaceData = collect($spaces)->map(fn ($space) => ['price' => $space['price_per_hour'], 'perPerson' => $space['per_person'], 'max' => $space['max_people'], 'label' => $space['label']]);
    @endphp

    <a href="{{ route('member.coworking.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-400 hover:text-navy-900"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
    <h1 class="heading-lg mt-3">Reservasi coworking</h1>

    <form method="POST" action="{{ route('member.coworking.store') }}" class="mt-8 grid gap-6 lg:grid-cols-12"
          x-data="{
              spaces: @js($spaceData),
              space: '{{ old('space_type', $selectedSpace) }}',
              start: '{{ old('start_time', '09:00') }}',
              end: '{{ old('end_time', '12:00') }}',
              people: {{ (int) old('capacity_needed', 1) }},
              get hours() { const [sh, sm] = this.start.split(':').map(Number); const [eh, em] = this.end.split(':').map(Number); const m = (eh * 60 + em) - (sh * 60 + sm); return m > 0 ? Math.ceil(m / 60) : 0 },
              get total() { const s = this.spaces[this.space]; return s ? s.price * this.hours * (s.perPerson ? this.people : 1) : 0 },
              rupiah(v) { return 'Rp' + Math.round(v).toLocaleString('id-ID') }
          }">
        @csrf
        <div class="space-y-6 lg:col-span-8">
            <div class="card">
                <div class="card-header"><h2 class="card-title">1. Pilih ruang</h2></div>
                <div class="card-body grid gap-3 sm:grid-cols-2">
                    @foreach ($spaces as $key => $space)
                        <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-navy-200 bg-white p-4 transition has-[:checked]:border-gold-400 has-[:checked]:bg-gold-50 has-[:checked]:ring-4 has-[:checked]:ring-gold-400/20">
                            <input type="radio" name="space_type" value="{{ $key }}" x-model="space" class="mt-1 text-brick-500 focus:ring-brick-400">
                            <span>
                                <span class="block font-bold text-navy-900">{{ $space['label'] }}</span>
                                <span class="mt-0.5 block text-xs text-navy-400">{{ $space['description'] }}</span>
                                <span class="mt-2 block text-sm font-bold text-navy-800">@rupiah($space['price_per_hour'])<span class="font-medium text-navy-400">/jam{{ $space['per_person'] ? '/orang' : '' }}</span></span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">2. Jadwal</h2>
                    <span class="text-xs font-semibold text-navy-400">Buka {{ $openingTime }} – {{ $closingTime }}</span>
                </div>
                <div class="card-body grid gap-5 sm:grid-cols-2">
                    <x-field name="reservation_date" label="Tanggal" required>
                        <input id="reservation_date" type="date" name="reservation_date" value="{{ old('reservation_date', today()->toDateString()) }}" min="{{ today()->toDateString() }}" required class="input">
                    </x-field>
                    <x-field name="capacity_needed" label="Jumlah orang" required>
                        <input id="capacity_needed" type="number" name="capacity_needed" x-model.number="people" min="1" :max="spaces[space]?.max" required class="input">
                        <p class="help" x-text="'Maksimal ' + (spaces[space]?.max ?? '-') + ' orang untuk ' + (spaces[space]?.label ?? '')"></p>
                    </x-field>
                    <x-field name="start_time" label="Jam mulai" required>
                        <input id="start_time" type="time" name="start_time" x-model="start" min="{{ $openingTime }}" max="{{ $closingTime }}" step="1800" required class="input">
                    </x-field>
                    <x-field name="end_time" label="Jam selesai" required>
                        <input id="end_time" type="time" name="end_time" x-model="end" min="{{ $openingTime }}" max="{{ $closingTime }}" step="1800" required class="input">
                    </x-field>
                    <x-field name="purpose" label="Keperluan" class="sm:col-span-2">
                        <input id="purpose" type="text" name="purpose" value="{{ old('purpose') }}" class="input" placeholder="Rapat tim, kerja harian, wawancara…">
                    </x-field>
                    <x-field name="notes" label="Catatan" class="sm:col-span-2">
                        <textarea id="notes" name="notes" rows="2" class="input">{{ old('notes') }}</textarea>
                    </x-field>
                </div>
            </div>
        </div>

        <aside class="lg:col-span-4">
            <div class="card sticky top-6 overflow-hidden">
                <div class="bg-navy-900 p-6 text-white">
                    <p class="text-xs font-semibold uppercase tracking-wider text-navy-300">Estimasi biaya</p>
                    <p class="mt-1 text-3xl font-extrabold" x-text="rupiah(total)"></p>
                    <p class="mt-1 text-sm text-navy-300" x-text="hours + ' jam' + (spaces[space]?.perPerson ? ' × ' + people + ' orang' : '')"></p>
                </div>
                <div class="card-body space-y-3">
                    <p class="rounded-xl bg-cream-100 p-3 text-xs text-navy-500">Ketersediaan dikonfirmasi pengurus. Pembayaran dilakukan setelah reservasi disetujui.</p>
                    <button :disabled="hours < 1" class="btn btn-accent w-full">Ajukan Reservasi</button>
                </div>
            </div>
        </aside>
    </form>
@endsection
