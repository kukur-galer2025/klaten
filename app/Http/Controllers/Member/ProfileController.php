<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('member.profile.edit', [
            'member' => $request->user()->member,
            'memberTypes' => Member::MEMBER_TYPES,
        ]);
    }

    /**
     * Save membership data. New or rejected data is (re)submitted for verification.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $member = $user->member;

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16', Rule::unique('members', 'nik')->ignore($member?->id)],
            'phone' => ['required', 'string', 'max:20'],
            'member_type' => ['required', Rule::in(array_keys(Member::MEMBER_TYPES))],
            'address' => ['nullable', 'string', 'max:500'],
            'origin_city' => ['nullable', 'string', 'max:255'],
            'current_city' => ['nullable', 'string', 'max:255'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
            'id_card_photo' => ['nullable', 'image', 'max:2048'],
            'data_consent' => [$member?->data_consent_at ? 'nullable' : 'accepted'],
        ], [
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'data_consent.accepted' => 'Anda perlu menyetujui penggunaan data.',
        ]);

        unset($data['data_consent']);
        $data['origin_city'] = ($data['origin_city'] ?? null) ?: 'Klaten';

        if ($request->hasFile('id_card_photo')) {
            if ($member?->id_card_photo) {
                Storage::disk('local')->delete($member->id_card_photo);
            }

            $data['id_card_photo'] = $request->file('id_card_photo')->store('id-cards', 'local');
        }

        $isResubmission = ! $member || $member->status === 'rejected';

        if ($isResubmission) {
            $data['status'] = 'pending';
            $data['data_consent_at'] = $member?->data_consent_at ?? now();
        }

        $user->member()->updateOrCreate(['user_id' => $user->id], $data);
        $user->update(['name' => $data['full_name'], 'phone' => $data['phone']]);

        return redirect()->route('member.dashboard')->with(
            'success',
            $isResubmission
                ? 'Data keanggotaan dikirim. Pengurus akan memverifikasi dalam 1×24 jam kerja.'
                : 'Data keanggotaan diperbarui.'
        );
    }
}
