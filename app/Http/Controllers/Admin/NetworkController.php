<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BootcampRegistration;
use App\Models\NetworkContribution;
use App\Models\NetworkProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NetworkController extends Controller
{
    public function index(Request $request): View
    {
        $profiles = NetworkProfile::query()
            ->withSum('contributions', 'hours')
            ->when($request->type, fn ($query, $type) => $query->where('type', $type))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('organization', 'like', "%{$search}%")
                        ->orWhere('expertise', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'active' THEN 1 ELSE 2 END")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $activeByType = NetworkProfile::active()->selectRaw('type, COUNT(*) as total')->groupBy('type')->pluck('total', 'type');

        return view('admin.network.index', [
            'profiles' => $profiles,
            'activeByType' => $activeByType,
            'statusCounts' => NetworkProfile::query()
                ->when($request->type, fn ($query, $type) => $query->where('type', $type))
                ->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'alumni' => BootcampRegistration::where('status', 'completed')->distinct()->count('user_id'),
            'totalHours' => (float) NetworkContribution::sum('hours'),
        ]);
    }

    public function create(Request $request): View
    {
        $type = array_key_exists((string) $request->query('type'), NetworkProfile::TYPES) ? $request->query('type') : 'mentor';

        return view('admin.network.create', ['profile' => new NetworkProfile(['type' => $type, 'is_public' => true])]);
    }

    /**
     * Profiles added by staff (e.g. after a partnership meeting) are active immediately.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $profile = NetworkProfile::create([
            ...$data,
            'status' => 'active',
            'verified_by' => $request->user()->id,
            'joined_at' => today(),
        ]);

        return redirect()->route('admin.network.show', $profile)->with('success', "{$profile->typeLabel()} {$profile->name} ditambahkan ke jejaring.");
    }

    public function show(NetworkProfile $profile): View
    {
        $profile->load([
            'user.member',
            'verifiedBy',
            'contributions' => fn ($query) => $query->with('recordedBy')->latest('contributed_on'),
            'mentoringSessions' => fn ($query) => $query->with('user')->latest(),
        ]);

        return view('admin.network.show', compact('profile'));
    }

    public function edit(NetworkProfile $profile): View
    {
        return view('admin.network.edit', compact('profile'));
    }

    public function update(Request $request, NetworkProfile $profile): RedirectResponse
    {
        $profile->update($this->validated($request, $profile));

        return redirect()->route('admin.network.show', $profile)->with('success', 'Profil jejaring diperbarui.');
    }

    public function destroy(NetworkProfile $profile): RedirectResponse
    {
        if ($profile->mentoringSessions()->whereIn('status', ['requested', 'scheduled'])->exists()) {
            return back()->with('error', 'Masih ada sesi mentoring berjalan. Selesaikan atau batalkan dahulu.');
        }

        $profile->delete();

        return redirect()->route('admin.network.index')->with('success', 'Profil dihapus dari jejaring.');
    }

    public function verify(Request $request, NetworkProfile $profile): RedirectResponse
    {
        if (! in_array($profile->status, ['pending', 'inactive'], true)) {
            return back()->with('error', 'Profil ini tidak dalam status yang dapat diaktifkan.');
        }

        $profile->update([
            'status' => 'active',
            'verified_by' => $request->user()->id,
            'joined_at' => $profile->joined_at ?? today(),
        ]);

        return back()->with('success', "{$profile->name} resmi bergabung sebagai {$profile->typeLabel()}.");
    }

    public function reject(Request $request, NetworkProfile $profile): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        if ($profile->status !== 'pending') {
            return back()->with('error', 'Hanya pendaftaran yang menunggu yang dapat ditolak.');
        }

        $profile->update(['status' => 'rejected', 'notes' => $data['reason'], 'verified_by' => $request->user()->id]);

        return back()->with('success', 'Pendaftaran ditolak.');
    }

    public function deactivate(Request $request, NetworkProfile $profile): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        if ($profile->status !== 'active') {
            return back()->with('error', 'Hanya profil aktif yang dapat dinonaktifkan.');
        }

        $profile->update(['status' => 'inactive', 'notes' => $data['reason']]);

        return back()->with('success', 'Profil dinonaktifkan dan disembunyikan dari website.');
    }

    public function storeContribution(Request $request, NetworkProfile $profile): RedirectResponse
    {
        $data = $request->validate([
            'contributed_on' => ['required', 'date', 'before_or_equal:today'],
            'activity' => ['required', 'string', 'max:255'],
            'hours' => ['nullable', 'numeric', 'min:0', 'max:999'],
            'beneficiaries' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $profile->contributions()->create([...$data, 'recorded_by' => $request->user()->id]);

        return back()->with('success', 'Kontribusi dicatat. Terima kasih atas dukungannya!');
    }

    public function destroyContribution(NetworkContribution $contribution): RedirectResponse
    {
        if ($contribution->mentoring_session_id) {
            return back()->with('error', 'Kontribusi dari sesi mentoring tercatat otomatis dan tidak dapat dihapus.');
        }

        $contribution->delete();

        return back()->with('success', 'Catatan kontribusi dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?NetworkProfile $profile = null): array
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(NetworkProfile::TYPES))],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'organization' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'partner_category' => ['nullable', 'required_if:type,mitra', Rule::in(array_keys(NetworkProfile::PARTNER_CATEGORIES))],
            'expertise' => ['nullable', 'string', 'max:500'],
            'availability' => ['nullable', 'string', 'max:255'],
            'contribution_offer' => ['nullable', 'string', 'max:2000'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'website' => ['nullable', 'url', 'max:255'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $data['is_public'] = $request->boolean('is_public');
        $data['share_contact'] = $data['type'] === 'mentor' && $request->boolean('share_contact');
        unset($data['photo']);

        if ($request->hasFile('photo')) {
            if ($profile?->photo) {
                Storage::disk('public')->delete($profile->photo);
            }

            $data['photo'] = $request->file('photo')->store('network', 'public');
        }

        return $data;
    }
}
