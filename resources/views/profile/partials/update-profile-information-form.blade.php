<section class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Informasi Akun</h2>
            <p class="muted mt-0.5">Nama tampilan dan email untuk masuk.</p>
        </div>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="card-body space-y-5">
        @csrf
        @method('patch')

        <div class="grid gap-5 sm:grid-cols-2">
            <x-field name="name" label="Nama">
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name" class="input">
            </x-field>
            <x-field name="email" label="Email">
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username" class="input">
            </x-field>
        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <p class="rounded-xl bg-gold-50 px-4 py-3 text-sm text-navy-700">
                Email Anda belum terverifikasi.
                <button form="send-verification" class="font-semibold text-brick-600 underline">Kirim ulang email verifikasi.</button>
            </p>
            @if (session('status') === 'verification-link-sent')
                <p class="text-sm font-medium text-sage-700">Tautan verifikasi baru telah dikirim.</p>
            @endif
        @endif

        <div class="flex items-center gap-3">
            <button class="btn btn-primary">Simpan</button>
            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)" class="text-sm font-medium text-sage-700">Tersimpan.</p>
            @endif
        </div>
    </form>
</section>
