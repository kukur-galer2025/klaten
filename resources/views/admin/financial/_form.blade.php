<div class="card mx-auto max-w-4xl">
    <div class="card-body grid gap-5 sm:grid-cols-2">
        <x-field name="type" label="Jenis transaksi" required class="sm:col-span-2">
            <div class="grid grid-cols-2 gap-2">
                @foreach (\App\Models\FinancialRecord::TYPES as $value => $label)
                    <label class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-navy-200 bg-white px-3 py-3 text-sm font-semibold text-navy-600 has-[:checked]:border-gold-400 has-[:checked]:bg-gold-50 has-[:checked]:text-navy-900">
                        <input type="radio" name="type" value="{{ $value }}" class="sr-only" @checked(old('type', $record->type) === $value)>
                        <x-icon :name="$value === 'income' ? 'trending' : 'cash'" class="h-4 w-4" /> {{ $label }}
                    </label>
                @endforeach
            </div>
        </x-field>
        <x-field name="fund_category" label="Kategori dana" required help="Pisahkan dana sosial, layanan produktif, operasional, dan program khusus.">
            <select id="fund_category" name="fund_category" class="input">
                @foreach (\App\Models\FinancialRecord::FUND_CATEGORIES as $value => $label)
                    <option value="{{ $value }}" @selected(old('fund_category', $record->fund_category) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </x-field>
        <x-field name="category" label="Pos anggaran" required>
            <input id="category" type="text" name="category" value="{{ old('category', $record->category) }}" required list="category-options" class="input" placeholder="Sewa, Utilitas, Gaji staf…">
            <datalist id="category-options">
                @foreach (['Sewa & deposit', 'Gaji staf', 'Utilitas', 'Kebersihan', 'Layanan sosial', 'Administrasi', 'Promosi', 'Perlengkapan', 'Renovasi', 'Bantuan darurat'] as $option)
                    <option value="{{ $option }}">
                @endforeach
            </datalist>
        </x-field>
        <x-field name="description" label="Keterangan" required class="sm:col-span-2">
            <input id="description" type="text" name="description" value="{{ old('description', $record->description) }}" required maxlength="255" class="input">
        </x-field>
        <x-field name="amount" label="Nominal (Rp)" required>
            <input id="amount" type="number" name="amount" value="{{ old('amount', $record->amount ? (int) $record->amount : '') }}" min="1" step="1" required class="input">
        </x-field>
        <x-field name="transaction_date" label="Tanggal transaksi" required>
            <input id="transaction_date" type="date" name="transaction_date" value="{{ old('transaction_date', $record->transaction_date?->toDateString()) }}" max="{{ today()->toDateString() }}" required class="input">
        </x-field>
        <x-field name="proof" label="Bukti transaksi" help="Nota, kuitansi, atau bukti transfer. JPG/PNG/PDF maks. 4 MB." class="sm:col-span-2">
            @if ($record->proof)
                <p class="mb-2 text-sm text-sage-700">Bukti sudah ada — unggah lagi untuk mengganti.</p>
            @endif
            <input id="proof" type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" class="input-file">
        </x-field>
        <x-field name="notes" label="Catatan" class="sm:col-span-2">
            <textarea id="notes" name="notes" rows="2" class="input">{{ old('notes', $record->notes) }}</textarea>
        </x-field>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-navy-100 px-6 py-4">
        <p class="flex items-center gap-2 text-xs text-navy-400"><x-icon name="shield" class="h-4 w-4 text-gold-600" /> Transaksi baru menunggu persetujuan Eksekutif sebelum masuk saldo.</p>
        <div class="flex gap-2">
            <a href="{{ route('admin.financial.index') }}" class="btn btn-outline">Batal</a>
            <button class="btn btn-primary">Simpan</button>
        </div>
    </div>
</div>
