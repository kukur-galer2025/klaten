@props(['payable', 'action', 'fundLabel' => 'Layanan Produktif', 'waiveLabel' => 'Bebaskan Biaya'])

<div {{ $attributes->merge(['class' => 'card']) }}>
    <div class="card-header">
        <h3 class="card-title">Pembayaran</h3>
        <span class="{{ $payable->paymentBadge() }}">{{ $payable->paymentStatusLabel() }}</span>
    </div>
    <div class="card-body space-y-4">
        <div>
            <p class="dl-term">Nominal</p>
            <p class="mt-1 text-2xl font-extrabold text-navy-900">@rupiah($payable->payableAmount())</p>
            <p class="mt-1 text-xs text-navy-400">Masuk ke buku kas: <span class="font-semibold text-navy-600">{{ $fundLabel }}</span></p>
        </div>

        @if ($payable->payment_proof)
            <a href="{{ route('admin.files.show', $payable->payment_proof) }}" target="_blank" rel="noopener" class="flex items-center justify-between gap-3 rounded-xl border border-navy-100 bg-cream-50 px-4 py-3 text-sm font-semibold text-navy-700 transition hover:border-gold-300">
                <span class="flex items-center gap-2"><x-icon name="document" class="h-4 w-4 text-gold-600" /> Lihat bukti transfer</span>
                <x-icon name="external" class="h-4 w-4 text-navy-300" />
            </a>
        @elseif ($payable->awaitsPayment())
            <p class="rounded-xl bg-cream-100 px-4 py-3 text-sm text-navy-400">Belum ada bukti transfer dari pengguna. Pembayaran tunai juga dapat dikonfirmasi langsung.</p>
        @endif

        @if ($payable->payment_status === 'paid')
            <p class="text-sm text-navy-500">Dikonfirmasi {{ $payable->paid_at?->locale('id')->isoFormat('D MMM Y, HH:mm') }}.</p>
        @endif

        @if ($payable->awaitsPayment())
            <div class="flex flex-wrap gap-2">
                <form method="POST" action="{{ $action }}" onsubmit="return confirm('Konfirmasi pembayaran sudah diterima? Pemasukan akan dicatat otomatis ke buku kas.')">
                    @csrf @method('PATCH')
                    <input type="hidden" name="action" value="confirm">
                    <button class="btn btn-success btn-sm"><x-icon name="check" class="h-4 w-4" /> Konfirmasi Lunas</button>
                </form>
                <form method="POST" action="{{ $action }}" onsubmit="return confirm('Bebaskan biaya layanan ini?')">
                    @csrf @method('PATCH')
                    <input type="hidden" name="action" value="waive">
                    <button class="btn btn-outline btn-sm"><x-icon name="gift" class="h-4 w-4" /> {{ $waiveLabel }}</button>
                </form>
            </div>
        @endif
    </div>
</div>
