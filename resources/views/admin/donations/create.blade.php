@extends('layouts.admin')

@section('title', 'Catat Donasi')
@section('page-title', 'Catat donasi offline')
@section('breadcrumb', 'Donasi & Sponsor')

@section('content')
    <form method="POST" action="{{ route('admin.donations.store') }}" enctype="multipart/form-data" class="mx-auto max-w-4xl space-y-6">
        @csrf
        <div class="flex items-start gap-3 rounded-2xl border border-navy-200 bg-white p-4 text-sm text-navy-600">
            <x-icon name="info" class="mt-0.5 h-5 w-5 flex-shrink-0 text-navy-400" />
            Untuk dana yang sudah diterima tunai/transfer. Donasi langsung terkonfirmasi dan otomatis tercatat di buku kas sesuai peruntukannya.
        </div>

        <div class="card">
            <div class="card-body grid gap-5 sm:grid-cols-2">
                <x-field name="donor_name" label="Nama donatur / lembaga" required class="sm:col-span-2">
                    <input id="donor_name" type="text" name="donor_name" value="{{ old('donor_name') }}" required class="input">
                </x-field>
                <x-field name="donor_email" label="Email">
                    <input id="donor_email" type="email" name="donor_email" value="{{ old('donor_email') }}" class="input">
                </x-field>
                <x-field name="donor_phone" label="Telepon">
                    <input id="donor_phone" type="text" name="donor_phone" value="{{ old('donor_phone') }}" class="input">
                </x-field>
                <x-field name="type" label="Jenis" required>
                    <select id="type" name="type" class="input">
                        @foreach (\App\Models\Donation::TYPES as $value => $label)
                            <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field name="fund_category" label="Peruntukan dana" required>
                    <select id="fund_category" name="fund_category" class="input">
                        @foreach (\App\Models\Donation::FUND_CATEGORIES as $value => $label)
                            <option value="{{ $value }}" @selected(old('fund_category') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field name="amount" label="Nominal (Rp)" required>
                    <input id="amount" type="number" name="amount" value="{{ old('amount') }}" min="1000" step="1000" required class="input">
                </x-field>
                <x-field name="donated_at" label="Tanggal diterima" required>
                    <input id="donated_at" type="date" name="donated_at" value="{{ old('donated_at', today()->toDateString()) }}" max="{{ today()->toDateString() }}" required class="input">
                </x-field>
                <x-field name="payment_method" label="Metode" required>
                    <select id="payment_method" name="payment_method" class="input">
                        @foreach (\App\Models\Donation::PAYMENT_METHODS as $value => $label)
                            <option value="{{ $value }}" @selected(old('payment_method') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field name="payment_proof" label="Bukti / kuitansi">
                    <input id="payment_proof" type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" class="input-file">
                </x-field>
                <x-field name="notes" label="Catatan" class="sm:col-span-2">
                    <textarea id="notes" name="notes" rows="2" class="input">{{ old('notes') }}</textarea>
                </x-field>
                <label class="flex items-center gap-3 text-sm text-navy-600 sm:col-span-2">
                    <input type="checkbox" name="is_anonymous" value="1" class="checkbox" @checked(old('is_anonymous'))> Donatur meminta anonim
                </label>
            </div>
            <div class="flex justify-end gap-2 border-t border-navy-100 px-6 py-4">
                <a href="{{ route('admin.donations.index') }}" class="btn btn-outline">Batal</a>
                <button class="btn btn-primary">Simpan & Catat ke Buku Kas</button>
            </div>
        </div>
    </form>
@endsection
