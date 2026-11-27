<x-guest-layout title="Lupa Kata Sandi">
    <div class="mb-8">
        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gold-100 text-gold-700"><x-icon name="key" class="h-6 w-6" /></span>
        <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-navy-900">Lupa kata sandi?</h1>
        <p class="mt-2 text-sm text-navy-400">Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat kata sandi baru.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-xl border border-sage-200 bg-sage-50 px-4 py-3 text-sm font-medium text-sage-800">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <x-field name="email" label="Email">
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="input">
        </x-field>
        <button type="submit" class="btn btn-primary btn-lg w-full">Kirim Tautan Reset</button>
    </form>

    <p class="mt-8 text-center text-sm text-navy-500">
        Ingat kata sandi? <a href="{{ route('login') }}" class="font-bold text-brick-600">Kembali masuk</a>
    </p>
</x-guest-layout>
