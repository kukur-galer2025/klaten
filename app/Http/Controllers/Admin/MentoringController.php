<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MentoringSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MentoringController extends Controller
{
    public function index(Request $request): View
    {
        $sessions = MentoringSession::with(['user', 'mentor'])
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->orderByRaw("CASE status WHEN 'requested' THEN 0 WHEN 'scheduled' THEN 1 ELSE 2 END")
            ->orderBy('scheduled_at')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = MentoringSession::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.mentoring.index', compact('sessions', 'counts'));
    }

    public function show(MentoringSession $session): View
    {
        $session->load(['user.member', 'mentor', 'handledBy', 'contribution']);

        return view('admin.mentoring.show', compact('session'));
    }

    public function schedule(Request $request, MentoringSession $session): RedirectResponse
    {
        $data = $request->validate([
            'scheduled_at' => ['required', 'date', 'after:now'],
            'location' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'location.required' => 'Isi ruang pertemuan atau tautan meeting.',
        ]);

        if (! $session->isOpen()) {
            return back()->with('error', 'Sesi ini sudah ditutup.');
        }

        $session->update([...$data, 'status' => 'scheduled', 'handled_by' => $request->user()->id]);

        return back()->with('success', 'Sesi mentoring dijadwalkan.');
    }

    /**
     * Completing a session books the mentor's time as a network contribution.
     */
    public function complete(Request $request, MentoringSession $session): RedirectResponse
    {
        $data = $request->validate([
            'duration_hours' => ['required', 'numeric', 'min:0.5', 'max:12'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($session->status !== 'scheduled') {
            return back()->with('error', 'Hanya sesi terjadwal yang dapat diselesaikan.');
        }

        DB::transaction(function () use ($session, $data, $request): void {
            $session->update([
                'status' => 'completed',
                'duration_hours' => $data['duration_hours'],
                'notes' => $data['notes'] ?? $session->notes,
                'handled_by' => $request->user()->id,
            ]);

            $session->contribution()->firstOrCreate([], [
                'network_profile_id' => $session->network_profile_id,
                'contributed_on' => ($session->scheduled_at ?? now())->toDateString(),
                'activity' => "Sesi mentoring: {$session->topic}",
                'hours' => $data['duration_hours'],
                'beneficiaries' => 1,
                'recorded_by' => $request->user()->id,
            ]);
        });

        return back()->with('success', 'Sesi selesai dan jam mentor tercatat sebagai kontribusi.');
    }

    public function decline(Request $request, MentoringSession $session): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        if (! $session->isOpen()) {
            return back()->with('error', 'Sesi ini sudah ditutup.');
        }

        $session->update(['status' => 'declined', 'notes' => $data['reason'], 'handled_by' => $request->user()->id]);

        return back()->with('success', 'Member akan melihat alasan sesi tidak dapat dilayani.');
    }
}
