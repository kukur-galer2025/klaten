@extends('layouts.member')

@section('title', 'Ajukan Virtual Office')

@section('content')
    @php $planFees = collect($plans)->map(fn ($plan) => $plan['monthly_fee']); @endphp

    <a href="{{ route('member.virtual-offices.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-400 hover:text-navy-900"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
    <h1 class="heading-lg mt-3">Ajukan virtual office</h1>

    <form method="POST" action="{{ route('member.virtual-offices.store') }}" class="mt-8 grid gap-6 lg:grid-cols-12"
          x-data="{ fees: @js($planFees), plan: '{{ old('plan', $selectedPlan) }}', months: {{ (int) old('duration_months', 3) }}, rupiah(v) { return 'Rp' + Math.round(v).toLocaleString('id-ID') } }">
        @csrf
        <div class="space-y-6 lg:col-span-8">
            <div class="card">
                <div class="card-header"><h2 class="card-title">1. Pilih paket</h2></div>
                <div class="card-body grid gap-3 md:grid-cols-3">
                    @foreach ($plans as $key => $plan)
                        <label class="flex cursor-pointer flex-col rounded-2xl border border-navy-200 bg-white p-5 transition has-[:checked]:border-gold-400 has-[:checked]:bg-gold-50 has-[:checked]:ring-4 has-[:checked]:ring-gold-400/20">
                            <span class="flex items-center justify-between">
                                <span class="font-extrabold text-navy-900">{{ $plan['label'] }}</span>
                                <input type="radio" name="plan" value="{{ $key }}" x-model="plan" class="text-brick-500 focus:ring-brick-400">
                            </span>
                            <span class="mt-2 text-xl font-extrabold text-navy-900">@rupiah($plan['monthly_fee'])<span class="text-xs font-medium text-navy-400">/bln</span></span>
                            <ul class="mt-3 space-y-1.5 text-xs text-navy-500">
                                @foreach ($plan['services'] as $service)
                                    <li class="flex gap-1.5"><x-icon name="check" class="h-3.5 w-3.5 flex-shrink-0 text-sage-500" />{{ $service }}</li>
                                @endforeach
                            </ul>
                        </label>
                    @endforeach
                </div>
                @error('plan')<p class="error px-6 pb-4">{{ $message }}</p>@enderror
            </div>

            <div class="card">
                <div class="card-header"><h2 class="card-title">2. Data usaha</h2></div>
                <div class="card-body grid gap-5 sm:grid-cols-2">
                    <x-field name="business_name" label="Nama usaha" required class="sm:col-span-2">
                        <input id="business_name" type="text" name="business_name" value="{{ old('business_name') }}" required class="input">
                    </x-field>
                    <x-field name="business_type" label="Bidang usaha">
                        <input id="business_type" type="text" name="business_type" value="{{ old('business_type') }}" class="input" placeholder="Kuliner, kriya, jasa digital…">
                    </x-field>
                    <x-field name="duration_months" label="Durasi langganan" required>
                        <select id="duration_months" name="duration_months" x-model.number="months" class="input">
                            @foreach ($durations as $duration)
                                <option value="{{ $duration }}">{{ $duration }} bulan</option>
                            @endforeach
                        </select>
                    </x-field>
                    <x-field name="nib" label="NIB (opsional)">
                        <input id="nib" type="text" name="nib" value="{{ old('nib') }}" class="input">
                    </x-field>
                    <x-field name="npwp" label="NPWP (opsional)">
                        <input id="npwp" type="text" name="npwp" value="{{ old('npwp') }}" class="input">
                    </x-field>
                    <x-field name="business_description" label="Deskripsi singkat usaha" class="sm:col-span-2">
                        <textarea id="business_description" name="business_description" rows="3" class="input">{{ old('business_description') }}</textarea>
                    </x-field>
                    <x-field name="notes" label="Catatan tambahan" class="sm:col-span-2">
                        <textarea id="notes" name="notes" rows="2" class="input">{{ old('notes') }}</textarea>
                    </x-field>
                </div>
            </div>
        </div>

        <aside class="lg:col-span-4">
            <div class="card sticky top-6 overflow-hidden">
                <div class="bg-navy-900 p-6 text-white">
                    <p class="text-xs font-semibold uppercase tracking-wider text-navy-300">Total biaya</p>
                    <p class="mt-1 text-3xl font-extrabold" x-text="rupiah((fees[plan] || 0) * months)"></p>
                    <p class="mt-1 text-sm text-navy-300" x-text="months + ' bulan × ' + rupiah(fees[plan] || 0)"></p>
                </div>
                <div class="card-body space-y-3">
                    <p class="rounded-xl bg-cream-100 p-3 text-xs text-navy-500">Pengajuan ditinjau tim Virtual Office & Coworking. Setelah disetujui, Anda dapat mentransfer dan mengunggah bukti pembayaran.</p>
                    <button class="btn btn-accent w-full">Kirim Pengajuan</button>
                </div>
            </div>
        </aside>
    </form>
@endsection
