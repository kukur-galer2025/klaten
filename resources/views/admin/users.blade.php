@extends('layouts.admin')

@section('title', 'Pengguna & Role')
@section('page-title', 'Pengguna & role')
@section('breadcrumb', 'Super Admin')

@section('content')
    <div class="grid gap-6 xl:grid-cols-12">
        <div class="xl:col-span-8">
            <form method="GET" class="flex flex-wrap gap-2">
                <select name="role" class="input w-auto" onchange="this.form.submit()">
                    <option value="">Semua role</option>
                    @foreach ($roles as $value => $label)
                        <option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <div class="relative">
                    <x-icon name="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-navy-300" />
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Nama atau email…" class="input w-64 pl-9">
                </div>
            </form>

            <div class="card mt-4 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead><tr><th>Pengguna</th><th>Role</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                        <tbody>
                            @foreach ($users as $user)
                                @php $isSelf = $user->is(auth()->user()); @endphp
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full {{ $user->isAdmin() ? 'bg-navy-900 text-gold-400' : 'bg-cream-200 text-navy-600' }} text-xs font-bold">{{ $user->initials() }}</span>
                                            <div>
                                                <p class="font-semibold text-navy-900">{{ $user->name }} @if ($isSelf)<span class="text-xs font-medium text-navy-400">(Anda)</span>@endif</p>
                                                <p class="text-xs text-navy-400">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($isSelf)
                                            <span class="badge tone-accent">{{ $user->roleLabel() }}</span>
                                        @else
                                            <form method="POST" action="{{ route('admin.users.role', $user) }}">
                                                @csrf @method('PATCH')
                                                <select name="role" class="input w-auto py-1.5 text-xs" onchange="if (confirm('Ubah role pengguna ini?')) this.form.submit()">
                                                    @foreach ($roles as $value => $label)
                                                        <option value="{{ $value }}" @selected($user->hasRole($value))>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        @endif
                                    </td>
                                    <td><span class="badge {{ $user->is_active ? 'tone-success' : 'tone-muted' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                    <td class="text-right">
                                        @unless ($isSelf)
                                            <form method="POST" action="{{ route('admin.users.toggle', $user) }}" onsubmit="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun ini?')">
                                                @csrf @method('PATCH')
                                                <button class="btn btn-sm {{ $user->is_active ? 'btn-danger' : 'btn-success' }}">{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                            </form>
                                        @endunless
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-6">{{ $users->links() }}</div>
        </div>

        <div class="xl:col-span-4">
            <form method="POST" action="{{ route('admin.users.store') }}" class="card sticky top-24">
                @csrf
                <div class="card-header">
                    <div>
                        <h2 class="card-title">Tambah akun pengurus</h2>
                        <p class="muted">Sesuai struktur organisasi</p>
                    </div>
                </div>
                <div class="card-body space-y-4">
                    <x-field name="name" label="Nama" required>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required class="input">
                    </x-field>
                    <x-field name="email" label="Email" required>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required class="input">
                    </x-field>
                    <x-field name="role" label="Role / divisi" required>
                        <select id="role" name="role" class="input">
                            @foreach ($staffRoles as $value => $label)
                                <option value="{{ $value }}" @selected(old('role') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-field>
                    <x-field name="password" label="Kata sandi awal" required help="Minta pengguna menggantinya setelah login pertama.">
                        <input id="password" type="text" name="password" required minlength="8" class="input font-mono" autocomplete="off">
                    </x-field>
                    <button class="btn btn-primary w-full"><x-icon name="plus" class="h-4 w-4" /> Buat Akun</button>
                </div>
            </form>
        </div>
    </div>
@endsection
