@extends('layouts.member')

@section('title', 'Data Keanggotaan')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow">Keanggotaan</p>
                <h1 class="heading-lg mt-1">Data keanggotaan</h1>
                <p class="muted mt-2">Data ini dipakai untuk verifikasi identitas dan keamanan penghuni.</p>
            </div>
            @if ($member)
                <span class="{{ $member->statusBadge() }} self-start sm:self-auto">{{ $member->statusLabel() }}</span>
            @endif
        </div>

        <form method="POST" action="{{ route('member.profile.update') }}" enctype="multipart/form-data" class="mt-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="card">
                <div class="card-header"><h2 class="card-title">Identitas</h2></div>
                <div class="card-body grid gap-5 sm:grid-cols-2">
                    <x-field name="full_name" label="Nama lengkap (sesuai KTP)" required class="sm:col-span-2">
                        <input id="full_name" type="text" name="full_name" value="{{ old('full_name', $member?->full_name ?? auth()->user()->name) }}" required class="input">
                    </x-field>
                    <x-field name="nik" label="NIK" required>
                        <input id="nik" type="text" name="nik" value="{{ old('nik', $member?->nik) }}" required inputmode="numeric" maxlength="16" pattern="[0-9]{16}" class="input font-mono tracking-wider">
                    </x-field>
                    <x-field name="phone" label="No. WhatsApp" required>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone', $member?->phone ?? auth()->user()->phone) }}" required class="input">
                    </x-field>
                    <x-field name="id_card_photo" label="Foto KTP" help="Disimpan di penyimpanan privat, hanya dapat dilihat petugas verifikasi. JPG/PNG maks. 2 MB." class="sm:col-span-2">
                        @if ($member?->id_card_photo)
                            <p class="mb-2 flex items-center gap-2 text-sm font-medium text-sage-700"><x-icon name="check-circle" class="h-4 w-4" /> Foto KTP sudah diunggah. Unggah lagi untuk mengganti.</p>
                        @endif
                        <input id="id_card_photo" type="file" name="id_card_photo" accept="image/*" class="input-file">
                    </x-field>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="card-title">Profil</h2></div>
                <div class="card-body grid gap-5 sm:grid-cols-2">
                    <x-field name="member_type" label="Kategori anggota" required class="sm:col-span-2">
                        <select id="member_type" name="member_type" class="input">
                            @foreach ($memberTypes as $value => $label)
                                <option value="{{ $value }}" @selected(old('member_type', $member?->member_type) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-field>
                    <x-field name="origin_city" label="Asal (kecamatan/kota di Klaten)">
                        <input id="origin_city" type="text" name="origin_city" value="{{ old('origin_city', $member?->origin_city ?? 'Klaten') }}" class="input">
                    </x-field>
                    <x-field name="current_city" label="Domisili saat ini">
                        <input id="current_city" type="text" name="current_city" value="{{ old('current_city', $member?->current_city ?? 'Jakarta') }}" class="input">
                    </x-field>
                    <x-field name="occupation" label="Pekerjaan / kegiatan">
                        <input id="occupation" type="text" name="occupation" value="{{ old('occupation', $member?->occupation) }}" class="input">
                    </x-field>
                    <x-field name="institution" label="Instansi / usaha / kampus">
                        <input id="institution" type="text" name="institution" value="{{ old('institution', $member?->institution) }}" class="input">
                    </x-field>
                    <x-field name="address" label="Alamat di Jakarta" class="sm:col-span-2">
                        <textarea id="address" name="address" rows="2" class="input">{{ old('address', $member?->address) }}</textarea>
                    </x-field>
                </div>
            </div>

            @if (! $member?->data_consent_at)
                <x-field name="data_consent">
                    <label class="flex items-start gap-3 rounded-xl border border-navy-100 bg-white p-4 text-sm text-navy-600">
                        <input type="checkbox" name="data_consent" value="1" class="checkbox mt-0.5">
                        <span>Saya menyetujui data diri saya digunakan untuk verifikasi, layanan, dan keamanan penghuni Klaten Shelter 89.</span>
                    </label>
                </x-field>
            @else
                <p class="flex items-center gap-2 text-xs text-navy-400"><x-icon name="shield" class="h-4 w-4 text-sage-500" /> Persetujuan penggunaan data diberikan {{ $member->data_consent_at->locale('id')->isoFormat('D MMMM Y') }}.</p>
            @endif

            <div class="flex justify-end gap-3">
                <a href="{{ route('member.dashboard') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">{{ ! $member || $member->status === 'rejected' ? 'Kirim untuk Verifikasi' : 'Simpan Perubahan' }}</button>
            </div>
        </form>
    </div>
@endsection
