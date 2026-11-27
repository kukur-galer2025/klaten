<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register', ['memberTypes' => Member::MEMBER_TYPES]);
    }

    /**
     * Register an account together with a pending membership awaiting verification.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'max:20'],
            'nik' => ['required', 'digits:16', Rule::unique('members', 'nik')],
            'member_type' => ['required', Rule::in(array_keys(Member::MEMBER_TYPES))],
            'occupation' => ['nullable', 'string', 'max:255'],
            'current_city' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'data_consent' => ['accepted'],
        ], [
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique' => 'NIK ini sudah terdaftar.',
            'data_consent.accepted' => 'Anda perlu menyetujui penggunaan data untuk mendaftar.',
        ]);

        $user = DB::transaction(function () use ($data): User {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => Hash::make($data['password']),
            ]);

            $user->assignRole(Role::findOrCreate('member', 'web'));

            $user->member()->create([
                'nik' => $data['nik'],
                'full_name' => $data['name'],
                'phone' => $data['phone'],
                'member_type' => $data['member_type'],
                'occupation' => $data['occupation'] ?? null,
                'current_city' => $data['current_city'] ?? 'Jakarta',
                'status' => 'pending',
                'data_consent_at' => now(),
            ]);

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('member.dashboard', absolute: false))
            ->with('success', 'Pendaftaran berhasil! Data Anda sedang diverifikasi pengurus.');
    }
}
