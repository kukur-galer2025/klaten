<x-guest-layout title="Verifikasi Email">
    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-navy-100 text-navy-700"><x-icon name="mail" class="h-6 w-6" /></span>
    <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-navy-900">Cek email Anda</h1>
    <p class="mt-2 text-sm text-navy-400">Terima kasih telah mendaftar! Klik tautan verifikasi yang kami kirim ke email Anda. Belum menerima? Kami bisa mengirim ulang.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-5 rounded-xl border border-sage-200 bg-sage-50 px-4 py-3 text-sm font-medium text-sage-800">Tautan verifikasi baru sudah dikirim ke email Anda.</div>
    @endif

    <div class="mt-8 flex items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary">Kirim Ulang Email</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-ghost">Keluar</button>
        </form>
    </div>
</x-guest-layout>
