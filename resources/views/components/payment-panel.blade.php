@props(['payable', 'action', 'canPay' => false, 'lockedMessage' => 'Pembayaran dibuka setelah pengajuan disetujui pengurus.'])

@php
    $bank = config('shelter.bank');
    $hasBank = filled($bank['account_number']);
@endphp

<div {{ $attributes->merge(['class' => 'card overflow-hidden']) }}>
    <div class="flex items-center justify-between gap-3 bg-navy-900 px-6 py-5 text-white">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-navy-300">Total Biaya</p>
            <p class="mt-1 text-2xl font-extrabold tracking-tight">@rupiah($payable->payableAmount())</p>
        </div>
        <span class="{{ $payable->paymentBadge() }}">{{ $payable->paymentStatusLabel() }}</span>
    </div>

    <div class="card-body space-y-4 text-sm">
        @if ($payable->payment_status === 'paid')
            <div class="flex items-start gap-3 rounded-xl bg-sage-50 p-4 text-sage-800">
                <x-icon name="check-circle" class="h-5 w-5 flex-shrink-0" />
                <p>Pembayaran sudah diverifikasi pada {{ $payable->paid_at?->locale('id')->isoFormat('D MMMM Y, HH:mm') }}. Terima kasih!</p>
            </div>
        @elseif (in_array($payable->payment_status, ['free', 'waived'], true))
            <div class="flex items-start gap-3 rounded-xl bg-navy-50 p-4 text-navy-700">
                <x-icon name="gift" class="h-5 w-5 flex-shrink-0" />
                <p>{{ $payable->payment_status === 'free' ? 'Layanan ini gratis, tidak perlu pembayaran.' : 'Biaya layanan ini dibebaskan melalui dukungan dana sosial.' }}</p>
            </div>
        @elseif (! $canPay)
            <div class="flex items-start gap-3 rounded-xl bg-cream-100 p-4 text-navy-500">
                <x-icon name="clock" class="h-5 w-5 flex-shrink-0" />
                <p>{{ $lockedMessage }}</p>
            </div>
        @else
            <div class="rounded-xl border border-gold-200 bg-gold-50 p-4">
                <p class="font-semibold text-navy-900">Transfer manual ke rekening pengelola</p>
                @if ($hasBank)
                    <dl class="mt-3 space-y-1.5 text-navy-700">
                        <div class="flex justify-between gap-3"><dt class="text-navy-400">Bank</dt><dd class="font-semibold">{{ $bank['name'] }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-navy-400">No. Rekening</dt><dd class="font-mono font-semibold tracking-wide">{{ $bank['account_number'] }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-navy-400">Atas Nama</dt><dd class="font-semibold">{{ $bank['account_holder'] }}</dd></div>
                    </dl>
                @else
                    <p class="mt-2 text-navy-500">Nomor rekening akan diinformasikan pengurus melalui WhatsApp/email setelah pengajuan disetujui.</p>
                @endif
                <p class="mt-3 text-xs text-navy-400">Tanpa payment gateway — pengurus memverifikasi bukti transfer secara manual.</p>
            </div>

            @if ($payable->payment_proof)
                <div class="flex items-center gap-2 rounded-xl bg-navy-50 px-4 py-3 text-navy-700">
                    <x-icon name="document" class="h-4 w-4" />
                    Bukti transfer sudah terkirim — menunggu verifikasi.
                </div>
            @endif

            <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <x-field name="payment_proof" :label="$payable->payment_proof ? 'Ganti bukti transfer' : 'Unggah bukti transfer'" help="JPG, PNG, atau PDF. Maksimal 2 MB.">
                    <input id="payment_proof" type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" required class="input-file">
                </x-field>
                <button type="submit" class="btn btn-primary w-full">
                    <x-icon name="upload" class="h-4 w-4" />
                    Kirim Bukti Pembayaran
                </button>
            </form>
        @endif
    </div>
</div>
