<section class="card border-brick-100" x-data="{ confirming: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
    <div class="card-header">
        <div>
            <h2 class="card-title text-brick-700">Hapus Akun</h2>
            <p class="muted mt-0.5">Akun dan akses layanan Anda akan dinonaktifkan secara permanen.</p>
        </div>
        <button type="button" @click="confirming = true" class="btn btn-danger">
            <x-icon name="trash" class="h-4 w-4" /> Hapus Akun
        </button>
    </div>

    <template x-teleport="body">
        <div x-show="confirming" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4" @keydown.escape.window="confirming = false">
            <div class="absolute inset-0 bg-navy-950/60 backdrop-blur-sm" @click="confirming = false"></div>
            <form method="post" action="{{ route('profile.destroy') }}" class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-lift">
                @csrf
                @method('delete')
                <h3 class="text-lg font-bold text-navy-900">Yakin ingin menghapus akun?</h3>
                <p class="mt-1 text-sm text-navy-400">Masukkan kata sandi untuk mengonfirmasi. Riwayat layanan tetap disimpan untuk keperluan pelaporan.</p>
                <input id="password" name="password" type="password" class="input mt-4" placeholder="Kata sandi">
                @foreach ($errors->userDeletion->get('password') as $message)
                    <p class="error">{{ $message }}</p>
                @endforeach
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" @click="confirming = false" class="btn btn-outline">Batal</button>
                    <button type="submit" class="btn btn-accent">Hapus Akun</button>
                </div>
            </form>
        </div>
    </template>
</section>
