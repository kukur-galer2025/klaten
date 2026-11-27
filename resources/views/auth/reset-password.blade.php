<x-guest-layout title="Atur Ulang Kata Sandi">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold tracking-tight text-navy-900">Buat kata sandi baru</h1>
        <p class="mt-2 text-sm text-navy-400">Gunakan minimal 8 karakter yang mudah Anda ingat namun sulit ditebak.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-field name="email" label="Email">
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" class="input">
        </x-field>
        <x-field name="password" label="Kata sandi baru">
            <input id="password" type="password" name="password" required autocomplete="new-password" class="input">
        </x-field>
        <x-field name="password_confirmation" label="Ulangi kata sandi">
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input">
        </x-field>

        <button type="submit" class="btn btn-primary btn-lg w-full">Simpan Kata Sandi</button>
    </form>
</x-guest-layout>
