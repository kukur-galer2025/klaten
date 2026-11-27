<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\MentoringSession;
use App\Models\NetworkProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NetworkController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $mentors = NetworkProfile::active()
            ->ofType('mentor')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('expertise', 'like', "%{$search}%")
                        ->orWhere('organization', 'like', "%{$search}%");
                });
            })
            ->withCount(['mentoringSessions as completed_sessions_count' => fn ($query) => $query->where('status', 'completed')])
            ->orderBy('name')
            ->get();

        return view('member.network.index', [
            'mentors' => $mentors,
            'sessions' => MentoringSession::with('mentor')->where('user_id', $user->id)->latest()->get(),
            'myProfiles' => $user->networkProfiles()->latest()->get(),
            'canRequest' => (bool) $user->member?->isActive(),
        ]);
    }

    public function requestSession(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'network_profile_id' => ['required', Rule::exists('network_profiles', 'id')->where('type', 'mentor')->where('status', 'active')->whereNull('deleted_at')],
            'topic' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20', 'max:2000'],
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
            'format' => ['required', Rule::in(array_keys(MentoringSession::FORMATS))],
        ], [
            'network_profile_id.exists' => 'Mentor ini sedang tidak menerima sesi.',
            'description.min' => 'Ceritakan kebutuhan Anda minimal 20 karakter agar mentor dapat bersiap.',
        ]);

        $hasOpenRequest = MentoringSession::where('user_id', $request->user()->id)
            ->where('network_profile_id', $data['network_profile_id'])
            ->whereIn('status', ['requested', 'scheduled'])
            ->exists();

        if ($hasOpenRequest) {
            return back()->with('error', 'Anda masih memiliki sesi yang berjalan dengan mentor ini.');
        }

        MentoringSession::create([
            ...$data,
            'user_id' => $request->user()->id,
            'status' => 'requested',
        ]);

        return redirect()->route('member.network.index')
            ->with('success', 'Permintaan mentoring terkirim. Pengurus akan mengatur jadwal dengan mentor.');
    }

    public function cancelSession(Request $request, MentoringSession $session): RedirectResponse
    {
        abort_unless($session->user_id === $request->user()->id, 403);

        if (! $session->isOpen()) {
            return back()->with('error', 'Sesi ini tidak dapat dibatalkan.');
        }

        $session->update(['status' => 'cancelled']);

        return back()->with('success', 'Sesi mentoring dibatalkan.');
    }
}
