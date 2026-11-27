@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.member')

@section('title', 'Akun & Kata Sandi')
@section('page-title', 'Akun & Kata Sandi')
@section('breadcrumb', 'Pengaturan akun')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        @unless (auth()->user()->isAdmin())
            <div>
                <p class="eyebrow">Pengaturan</p>
                <h1 class="heading-lg mt-1">Akun & kata sandi</h1>
            </div>
        @endunless

        @include('profile.partials.update-profile-information-form')
        @include('profile.partials.update-password-form')

        @unless (auth()->user()->isAdmin())
            @include('profile.partials.delete-user-form')
        @endunless
    </div>
@endsection
