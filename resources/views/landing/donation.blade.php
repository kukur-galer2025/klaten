@extends('layouts.app')

@section('title', 'Donasi & Sponsor')

@section('content')
    @php $bank = config('shelter.bank'); @endphp

    <x-page-hero eyebrow="Saling Membantu" title="Dukung rumah bersama warga Klaten" description="Donasi, sponsor kamar, hibah, dan CSR Anda dicatat terpisah sesuai peruntukannya serta dilaporkan secara transparan." />

    <section class="py-16">
        <div class="container-page grid gap-8 lg:grid-cols-12">
            {{-- Form --}}
            <div class="lg:col-span-7">
                <form method="POST" action="{{ route('donation.submit') }}" enctype="multipart/form-data" class="card" x-data="{ amount: {{ (int) old('amount', 100000) }} }">
                    @csrf
                    <div class="card-header">
                        <div>
                            <h2 class="card-title">Formulir Donasi</h2>
                            <p class="muted mt-0.5">Tanpa payment gateway — transfer manual lalu unggah bukti.</p>
                        </div>
                    </div>
                    <div class="card-body space-y-6">
                        <x-field name="amount" label="Nominal donasi" required>
                            <div class="mb-3 grid grid-cols-3 gap-2 sm:grid-cols-5">
                                @foreach ([50000, 100000, 250000, 500000, 1000000] as $preset)
                                    <button type="button" @click="amount = {{ $preset }}" :class="amount == {{ $preset }} ? 'border-gold-400 bg-gold-50 text-navy-900 ring-4 ring-gold-400/20' : 'border-navy-200 text-navy-600 hover:border-navy-300'" class="rounded-xl border bg-white px-2 py-2.5 text-sm font-bold transition">@rupiah($preset)</button>
                                @endforeach
                            </div>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-navy-400">Rp</span>
                                <input id="amount" type="number" name="amount" x-model="amount" min="10000" step="1000" required class="input pl-11 text-lg font-bold">
                            </div>
                        </x-field>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-field name="fund_category" label="Peruntukan dana" required>
                                <select id="fund_category" name="fund_category" class="input">
                                    @foreach (\App\Models\Donation::FUND_CATEGORIES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('fund_category') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                            <x-field name="type" label="Jenis" required>
                                <select id="type" name="type" class="input">
                                    @foreach (\App\Models\Donation::TYPES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-field name="donor_name" label="Nama donatur / lembaga" required class="sm:col-span-2">
                                <input id="donor_name" type="text" name="donor_name" value="{{ old('donor_name', auth()->user()?->name) }}" required class="input">
                            </x-field>
                            <x-field name="donor_email" label="Email">
                                <input id="donor_email" type="email" name="donor_email" value="{{ old('donor_email', auth()->user()?->email) }}" class="input">
                            </x-field>
                            <x-field name="donor_phone" label="No. WhatsApp">
                                <input id="donor_phone" type="tel" name="donor_phone" value="{{ old('donor_phone') }}" class="input">
                            </x-field>
                        </div>

                        <x-field name="payment_method" label="Metode pembayaran" required>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach (\App\Models\Donation::PAYMENT_METHODS as $value => $label)
                                    <label class="flex cursor-pointer items-center justify-center rounded-xl border border-navy-200 bg-white px-3 py-2.5 text-sm font-semibold text-navy-600 transition has-[:checked]:border-gold-400 has-[:checked]:bg-gold-50 has-[:checked]:text-navy-900">
                                        <input type="radio" name="payment_method" value="{{ $value }}" class="sr-only" @checked(old('payment_method', 'transfer') === $value)>
                                        {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                        </x-field>

                        <x-field name="payment_proof" label="Bukti transfer" help="Opsional, tetapi mempercepat verifikasi. JPG/PNG/PDF maks. 2 MB.">
                            <input id="payment_proof" type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" class="input-file">
                        </x-field>

                        <x-field name="notes" label="Pesan / doa (opsional)">
                            <textarea id="notes" name="notes" rows="3" class="input">{{ old('notes') }}</textarea>
                        </x-field>

                        <label class="flex items-center gap-3 text-sm text-navy-600">
                            <input type="checkbox" name="is_anonymous" value="1" class="checkbox" @checked(old('is_anonymous'))>
                            Sembunyikan nama saya (tampil sebagai “Hamba Allah”)
                        </label>

                        <button type="submit" class="btn btn-accent btn-lg w-full"><x-icon name="heart" class="h-5 w-5" /> Kirim Donasi</button>
                    </div>
                </form>
            </div>

            {{-- Transparansi --}}
            <div class="space-y-6 lg:col-span-5">
                <div class="relative overflow-hidden rounded-2xl bg-navy-900 p-7 text-white">
                    <x-rings class="-right-32 -top-32 h-[400px] w-[400px] text-white" />
                    <p class="relative text-xs font-semibold uppercase tracking-wider text-navy-300">Total donasi terverifikasi</p>
                    <p class="relative mt-2 text-4xl font-extrabold">@rupiah($totalDonations)</p>
                    <p class="relative mt-1 text-sm text-navy-300">dari {{ number_format($donorCount, 0, ',', '.') }} donasi</p>
                    <div class="relative mt-6 space-y-3">
                        @foreach (\App\Models\Donation::FUND_CATEGORIES as $key => $label)
                            @php $share = $totalDonations > 0 ? ($fundTotals[$key] / $totalDonations * 100) : 0; @endphp
                            <div>
                                <div class="flex justify-between text-sm"><span class="text-navy-200">{{ \App\Models\FinancialRecord::FUND_CATEGORIES[$key] }}</span><span class="font-bold">@rupiah($fundTotals[$key])</span></div>
                                <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-white/10"><div class="h-full rounded-full {{ ['bg-brick-400', 'bg-gold-400', 'bg-sage-400'][$loop->index] }}" style="width: {{ $share }}%"></div></div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card card-body">
                    <h3 class="flex items-center gap-2 font-bold text-navy-900"><x-icon name="bank" class="h-5 w-5 text-gold-600" /> Rekening donasi</h3>
                    @if (filled($bank['account_number']))
                        <dl class="mt-4 space-y-2 text-sm">
                            <div class="flex justify-between"><dt class="text-navy-400">Bank</dt><dd class="font-semibold text-navy-800">{{ $bank['name'] }}</dd></div>
                            <div class="flex justify-between"><dt class="text-navy-400">No. Rekening</dt><dd class="font-mono font-bold text-navy-900">{{ $bank['account_number'] }}</dd></div>
                            <div class="flex justify-between"><dt class="text-navy-400">Atas Nama</dt><dd class="font-semibold text-navy-800">{{ $bank['account_holder'] }}</dd></div>
                        </dl>
                    @else
                        <p class="mt-3 text-sm text-navy-500">Isi formulir terlebih dahulu — tim keuangan akan menghubungi Anda dengan informasi rekening resmi.</p>
                    @endif
                </div>

                <div class="card">
                    <div class="card-header"><h3 class="card-title">Donatur terbaru</h3></div>
                    <ul class="divide-y divide-navy-100">
                        @forelse ($recentDonors as $donor)
                            <li class="flex items-center gap-3 px-6 py-3.5">
                                <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-brick-50 text-brick-500"><x-icon name="heart" class="h-4 w-4" /></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-navy-800">{{ $donor->displayName() }}</p>
                                    <p class="text-xs text-navy-400">{{ $donor->typeLabel() }} · {{ $donor->donated_at->locale('id')->diffForHumans() }}</p>
                                </div>
                            </li>
                        @empty
                            <li><x-empty-state icon="heart" title="Jadilah donatur pertama" description="Setiap dukungan berarti bagi warga Klaten di Jakarta." /></li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
