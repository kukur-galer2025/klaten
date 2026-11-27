<x-guest-layout title="Daftar Member" width="max-w-2xl">
    <div class="mb-8">
        <p class="eyebrow">Langkah 1 · Datang</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-navy-900">Daftar sebagai member</h1>
        <p class="mt-2 text-sm text-navy-400">Isi data diri untuk diverifikasi pengurus. Setelah terverifikasi, Anda dapat memakai seluruh layanan.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <div class="card card-body space-y-5">
            <p class="text-xs font-bold uppercase tracking-wider text-navy-300">Data Diri</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-field name="name" label="Nama lengkap (sesuai KTP)" required class="sm:col-span-2">
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="input">
                </x-field>
                <x-field name="nik" label="NIK" required help="16 digit sesuai KTP. Disimpan aman & tidak ditampilkan publik.">
                    <input id="nik" type="text" name="nik" value="{{ old('nik') }}" required inputmode="numeric" maxlength="16" pattern="[0-9]{16}" class="input font-mono tracking-wider">
                </x-field>
                <x-field name="phone" label="No. WhatsApp" required>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required class="input" placeholder="08xxxxxxxxxx">
                </x-field>
                <x-field name="member_type" label="Saya mendaftar sebagai" required class="sm:col-span-2">
                    <div class="grid gap-2 sm:grid-cols-2">
                        @foreach ($memberTypes as $value => $label)
                            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-navy-200 bg-white px-4 py-3 text-sm font-medium text-navy-700 transition has-[:checked]:border-gold-400 has-[:checked]:bg-gold-50 has-[:checked]:ring-4 has-[:checked]:ring-gold-400/20">
                                <input type="radio" name="member_type" value="{{ $value }}" class="text-brick-500 focus:ring-brick-400" @checked(old('member_type', 'warga') === $value)>
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </x-field>
                <x-field name="occupation" label="Pekerjaan / kegiatan">
                    <input id="occupation" type="text" name="occupation" value="{{ old('occupation') }}" class="input" placeholder="Contoh: Karyawan, mahasiswa, pelaku UMKM">
                </x-field>
                <x-field name="current_city" label="Domisili saat ini">
                    <input id="current_city" type="text" name="current_city" value="{{ old('current_city', 'Jakarta') }}" class="input">
                </x-field>
            </div>
        </div>

        <div class="card card-body space-y-5">
            <p class="text-xs font-bold uppercase tracking-wider text-navy-300">Akun</p>
            <x-field name="email" label="Email" required>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="input">
            </x-field>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-field name="password" label="Kata sandi" required>
                    <input id="password" type="password" name="password" required autocomplete="new-password" class="input">
                </x-field>
                <x-field name="password_confirmation" label="Ulangi kata sandi" required>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input">
                </x-field>
            </div>
        </div>

        <x-field name="data_consent">
            <label class="flex items-start gap-3 rounded-xl border border-navy-100 bg-white p-4 text-sm text-navy-600">
                <input type="checkbox" name="data_consent" value="1" class="checkbox mt-0.5" @checked(old('data_consent'))>
                <span>Saya menyetujui data diri saya digunakan oleh Klaten Shelter 89 untuk keperluan verifikasi, layanan, dan keamanan penghuni, serta tidak dibagikan kepada pihak lain tanpa persetujuan saya.</span>
            </label>
        </x-field>

        <button type="submit" class="btn btn-accent btn-lg w-full">
            Daftar & Kirim untuk Verifikasi
            <x-icon name="arrow-right" class="h-4 w-4" />
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-navy-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-bold text-brick-600 hover:text-brick-700">Masuk</a>
    </p>
</x-guest-layout>
