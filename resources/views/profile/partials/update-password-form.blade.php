<section class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Ubah Kata Sandi</h2>
            <p class="muted mt-0.5">Gunakan kata sandi yang panjang dan unik agar akun tetap aman.</p>
        </div>
    </div>

    <form method="post" action="{{ route('password.update') }}" class="card-body space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="label">Kata sandi saat ini</label>
            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" class="input">
            @foreach ($errors->updatePassword->get('current_password') as $message)
                <p class="error">{{ $message }}</p>
            @endforeach
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="update_password_password" class="label">Kata sandi baru</label>
                <input id="update_password_password" name="password" type="password" autocomplete="new-password" class="input">
                @foreach ($errors->updatePassword->get('password') as $message)
                    <p class="error">{{ $message }}</p>
                @endforeach
            </div>
            <div>
                <label for="update_password_password_confirmation" class="label">Ulangi kata sandi baru</label>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="input">
                @foreach ($errors->updatePassword->get('password_confirmation') as $message)
                    <p class="error">{{ $message }}</p>
                @endforeach
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button class="btn btn-primary">Perbarui Kata Sandi</button>
            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)" class="text-sm font-medium text-sage-700">Kata sandi diperbarui.</p>
            @endif
        </div>
    </form>
</section>
