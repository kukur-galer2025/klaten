@extends('layouts.member')

@section('title', 'Pesan Kamar')

@section('content')
    @php
        $roomData = $rooms->mapWithKeys(fn ($room) => [$room->id => [
            'name' => $room->name,
            'night' => (float) $room->price_per_night,
            'month' => (float) $room->price_per_month,
            'capacity' => $room->capacity,
            'type' => $room->typeLabel(),
        ]]);
    @endphp

    <a href="{{ route('member.bookings.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-400 hover:text-navy-900"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
    <h1 class="heading-lg mt-3">Pesan kamar rumah singgah</h1>

    @if ($rooms->isEmpty())
        <div class="card mt-8"><x-empty-state icon="home" title="Belum ada kamar yang dapat dipesan" description="Semua kamar sedang dalam perawatan. Silakan hubungi pengurus." /></div>
    @else
        <form method="POST" action="{{ route('member.bookings.store') }}"
              x-data="{
                  rooms: @js($roomData),
                  roomId: '{{ old('room_id', $selectedRoom?->id ?? $rooms->first()->id) }}',
                  checkIn: '{{ old('check_in', today()->toDateString()) }}',
                  checkOut: '{{ old('check_out', today()->addDay()->toDateString()) }}',
                  type: '{{ old('duration_type', 'night') }}',
                  get days() { const d = (new Date(this.checkOut) - new Date(this.checkIn)) / 86400000; return d > 0 ? Math.round(d) : 0 },
                  get room() { return this.rooms[this.roomId] },
                  get units() { return this.type === 'night' ? this.days : Math.max(1, Math.ceil(this.days / 30)) },
                  get total() { return this.room ? (this.type === 'night' ? this.room.night : this.room.month) * this.units : 0 },
                  rupiah(v) { return 'Rp' + Math.round(v).toLocaleString('id-ID') }
              }"
              class="mt-8 grid gap-6 lg:grid-cols-12">
            @csrf
            <div class="space-y-6 lg:col-span-8">
                <div class="card">
                    <div class="card-header"><h2 class="card-title">1. Pilih kamar</h2></div>
                    <div class="card-body grid gap-3 sm:grid-cols-2">
                        @foreach ($rooms as $room)
                            <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-navy-200 bg-white p-4 transition has-[:checked]:border-gold-400 has-[:checked]:bg-gold-50 has-[:checked]:ring-4 has-[:checked]:ring-gold-400/20">
                                <input type="radio" name="room_id" value="{{ $room->id }}" x-model="roomId" class="mt-1 text-brick-500 focus:ring-brick-400">
                                <span class="flex-1">
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="font-bold text-navy-900">{{ $room->name }}</span>
                                        <span class="font-mono text-xs font-semibold text-navy-400">{{ $room->room_number }}</span>
                                    </span>
                                    <span class="mt-0.5 block text-xs text-navy-400">{{ $room->typeLabel() }} · {{ $room->capacity }} orang · Lt. {{ $room->floor }}</span>
                                    <span class="mt-2 block text-sm font-bold text-navy-800">@rupiah($room->price_per_night)<span class="font-medium text-navy-400">/malam</span> · @rupiah($room->price_per_month)<span class="font-medium text-navy-400">/bln</span></span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('room_id')<p class="error px-6 pb-4">{{ $message }}</p>@enderror
                </div>

                <div class="card">
                    <div class="card-header"><h2 class="card-title">2. Tanggal & keperluan</h2></div>
                    <div class="card-body grid gap-5 sm:grid-cols-2">
                        <x-field name="check_in" label="Check-in" required>
                            <input id="check_in" type="date" name="check_in" x-model="checkIn" min="{{ today()->toDateString() }}" required class="input">
                        </x-field>
                        <x-field name="check_out" label="Check-out" required>
                            <input id="check_out" type="date" name="check_out" x-model="checkOut" :min="checkIn" required class="input">
                        </x-field>
                        <x-field name="duration_type" label="Skema tarif" required>
                            <select id="duration_type" name="duration_type" x-model="type" class="input">
                                <option value="night">Per malam</option>
                                <option value="month">Per bulan (≥ 30 malam)</option>
                            </select>
                        </x-field>
                        <x-field name="purpose" label="Keperluan" required>
                            <select id="purpose" name="purpose" class="input">
                                @foreach (\App\Models\Booking::PURPOSES as $value => $label)
                                    <option value="{{ $value }}" @selected(old('purpose') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </x-field>
                        <x-field name="notes" label="Catatan untuk pengurus" help="Misalnya: jadwal kontrol RS, kebutuhan khusus, atau permohonan subsidi biaya." class="sm:col-span-2">
                            <textarea id="notes" name="notes" rows="3" class="input">{{ old('notes') }}</textarea>
                        </x-field>
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-4">
                <div class="card sticky top-6 overflow-hidden">
                    <div class="bg-navy-900 p-6 text-white">
                        <p class="text-xs font-semibold uppercase tracking-wider text-navy-300">Estimasi biaya</p>
                        <p class="mt-1 text-3xl font-extrabold" x-text="rupiah(total)"></p>
                        <p class="mt-1 text-sm text-navy-300" x-text="room ? room.name : ''"></p>
                    </div>
                    <div class="card-body space-y-3 text-sm">
                        <div class="flex justify-between"><span class="text-navy-400">Lama menginap</span><span class="font-semibold text-navy-800" x-text="days + ' malam'"></span></div>
                        <div class="flex justify-between"><span class="text-navy-400">Ditagih</span><span class="font-semibold text-navy-800" x-text="units + (type === 'night' ? ' malam' : ' bulan')"></span></div>
                        <p class="rounded-xl bg-cream-100 p-3 text-xs text-navy-500">Pembayaran dilakukan setelah booking disetujui, melalui transfer manual dan unggah bukti.</p>
                        <button type="submit" :disabled="days < 1" class="btn btn-accent w-full">Ajukan Booking</button>
                    </div>
                </div>
            </aside>
        </form>
    @endif
@endsection
