<?php

namespace App\Http\Controllers;

use App\Models\BootcampRegistration;
use App\Models\NetworkContribution;
use App\Models\NetworkProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NetworkController extends Controller
{
    /**
     * Public "Pusat Koneksi" page: showcase, impact numbers and the join form.
     */
    public function index(Request $request): View
    {
        $counts = NetworkProfile::active()
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return view('landing.network', [
            'counts' => $counts,
            'alumni' => BootcampRegistration::where('status', 'completed')->distinct()->count('user_id'),
            'totalHours' => (float) NetworkContribution::sum('hours'),
            'mentors' => NetworkProfile::showcased()->ofType('mentor')->latest('joined_at')->take(8)->get(),
            'partners' => NetworkProfile::showcased()->ofType('mitra')->orderBy('name')->get(),
            'volunteers' => NetworkProfile::showcased()->ofType('relawan')->latest('joined_at')->take(12)->get(),
            'selectedType' => array_key_exists((string) $request->query('sebagai'), NetworkProfile::TYPES) ? $request->query('sebagai') : 'mentor',
        ]);
    }

    public function apply(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(NetworkProfile::TYPES))],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'organization' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'contact_person' => ['nullable', 'required_if:type,mitra', 'string', 'max:255'],
            'partner_category' => ['nullable', 'required_if:type,mitra', Rule::in(array_keys(NetworkProfile::PARTNER_CATEGORIES))],
            'expertise' => ['nullable', 'required_unless:type,mitra', 'string', 'max:500'],
            'availability' => ['nullable', 'string', 'max:255'],
            'contribution_offer' => ['required', 'string', 'max:2000'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'website' => ['nullable', 'url', 'max:255'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'is_public' => ['nullable', 'boolean'],
            'share_contact' => ['nullable', 'boolean'],
            'data_consent' => ['accepted'],
        ], [
            'contact_person.required_if' => 'Nama narahubung wajib diisi untuk mitra.',
            'partner_category.required_if' => 'Pilih bentuk kemitraan.',
            'expertise.required_unless' => 'Tuliskan bidang keahlian atau keterampilan Anda.',
            'data_consent.accepted' => 'Anda perlu menyetujui penggunaan data.',
        ]);

        $alreadyRegistered = NetworkProfile::where('type', $data['type'])
            ->where('email', $data['email'])
            ->whereIn('status', ['pending', 'active'])
            ->exists();

        if ($alreadyRegistered) {
            return back()->withInput()->with('error', 'Email ini sudah terdaftar sebagai '.NetworkProfile::TYPES[$data['type']]['label'].'.');
        }

        unset($data['data_consent'], $data['photo']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('network', 'public');
        }

        NetworkProfile::create([
            ...$data,
            'user_id' => $request->user()?->id,
            'is_public' => $request->boolean('is_public'),
            'share_contact' => $data['type'] === 'mentor' && $request->boolean('share_contact'),
            'status' => 'pending',
            'data_consent_at' => now(),
        ]);

        return redirect()->route('network')->with(
            'success',
            'Terima kasih! Pendaftaran '.NetworkProfile::TYPES[$data['type']]['label'].' Anda akan dihubungi pengurus dalam 3 hari kerja.'
        );
    }
}
