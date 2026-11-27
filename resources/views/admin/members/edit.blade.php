@extends('layouts.admin')

@section('title', 'Ubah Member')
@section('page-title', 'Ubah data member')
@section('breadcrumb', 'Member / '.$member->full_name)

@section('content')
    <form method="POST" action="{{ route('admin.members.update', $member) }}" class="card mx-auto max-w-4xl">
        @csrf
        @method('PUT')
        <div class="card-body grid gap-5 sm:grid-cols-2">
            <x-field name="full_name" label="Nama lengkap" required class="sm:col-span-2">
                <input id="full_name" type="text" name="full_name" value="{{ old('full_name', $member->full_name) }}" required class="input">
            </x-field>
            <x-field name="nik" label="NIK" required>
                <input id="nik" type="text" name="nik" value="{{ old('nik', $member->nik) }}" required maxlength="16" class="input font-mono">
            </x-field>
            <x-field name="phone" label="Telepon">
                <input id="phone" type="text" name="phone" value="{{ old('phone', $member->phone) }}" class="input">
            </x-field>
            <x-field name="member_type" label="Kategori" required>
                <select id="member_type" name="member_type" class="input">
                    @foreach ($memberTypes as $value => $label)
                        <option value="{{ $value }}" @selected(old('member_type', $member->member_type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </x-field>
            <x-field name="status" label="Status" required>
                <select id="status" name="status" class="input">
                    @foreach (\App\Models\Member::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $member->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </x-field>
            <x-field name="origin_city" label="Asal">
                <input id="origin_city" type="text" name="origin_city" value="{{ old('origin_city', $member->origin_city) }}" class="input">
            </x-field>
            <x-field name="current_city" label="Domisili">
                <input id="current_city" type="text" name="current_city" value="{{ old('current_city', $member->current_city) }}" class="input">
            </x-field>
            <x-field name="occupation" label="Pekerjaan">
                <input id="occupation" type="text" name="occupation" value="{{ old('occupation', $member->occupation) }}" class="input">
            </x-field>
            <x-field name="institution" label="Instansi / usaha">
                <input id="institution" type="text" name="institution" value="{{ old('institution', $member->institution) }}" class="input">
            </x-field>
            <x-field name="address" label="Alamat" class="sm:col-span-2">
                <textarea id="address" name="address" rows="2" class="input">{{ old('address', $member->address) }}</textarea>
            </x-field>
            <x-field name="notes" label="Catatan internal" class="sm:col-span-2">
                <textarea id="notes" name="notes" rows="2" class="input">{{ old('notes', $member->notes) }}</textarea>
            </x-field>
        </div>
        <div class="flex justify-end gap-2 border-t border-navy-100 px-6 py-4">
            <a href="{{ route('admin.members.show', $member) }}" class="btn btn-outline">Batal</a>
            <button class="btn btn-primary">Simpan</button>
        </div>
    </form>
@endsection
