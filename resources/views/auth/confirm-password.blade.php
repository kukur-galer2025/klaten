<x-guest-layout title="Konfirmasi Kata Sandi">
    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brick-50 text-brick-600"><x-icon name="lock" class="h-6 w-6" /></span>
    <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-navy-900">Konfirmasi kata sandi</h1>
    <p class="mt-2 text-sm text-navy-400">Ini area aman. Masukkan kata sandi Anda untuk melanjutkan.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-8 space-y-5">
        @csrf
        <x-field name="password" label="Kata sandi">
            <input id="password" type="password" name="password" required autocomplete="current-password" class="input">
        </x-field>
        <button type="submit" class="btn btn-primary btn-lg w-full">Konfirmasi</button>
    </form>
</x-guest-layout>
