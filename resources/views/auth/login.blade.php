<x-guest-layout title="Masuk">
    <div class="mb-8">
        <p class="eyebrow">Selamat datang kembali</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-navy-900">Masuk ke akun Anda</h1>
        <p class="mt-2 text-sm text-navy-400">Akses layanan member atau panel pengelola Klaten Shelter 89.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-xl border border-sage-200 bg-sage-50 px-4 py-3 text-sm font-medium text-sage-800">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <x-field name="email" label="Email">
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="input" placeholder="nama@email.com">
        </x-field>

        <x-field name="password">
            <div class="mb-1.5 flex items-center justify-between">
                <label for="password" class="label !mb-0">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-brick-600 hover:text-brick-700">Lupa kata sandi?</a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="input" placeholder="••••••••">
        </x-field>

        <label for="remember_me" class="flex items-center gap-2 text-sm text-navy-600">
            <input id="remember_me" type="checkbox" name="remember" class="checkbox">
            Ingat saya di perangkat ini
        </label>

        <button type="submit" class="btn btn-primary btn-lg w-full">
            Masuk
            <x-icon name="arrow-right" class="h-4 w-4" />
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-navy-500">
        Belum menjadi member?
        <a href="{{ route('register') }}" class="font-bold text-brick-600 hover:text-brick-700">Daftar sekarang</a>
    </p>
</x-guest-layout>
