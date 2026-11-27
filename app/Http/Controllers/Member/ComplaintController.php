<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $complaints = Complaint::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('member.complaints.index', compact('complaints'));
    }

    public function create(): View
    {
        return view('member.complaints.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(array_keys(Complaint::CATEGORIES))],
            'priority' => ['required', Rule::in(array_keys(Complaint::PRIORITIES))],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $user = $request->user();

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('complaints', 'local');
        }

        $complaint = Complaint::create([
            ...$data,
            'user_id' => $user->id,
            'reporter_name' => $user->member?->full_name ?? $user->name,
            'reporter_email' => $user->email,
            'reporter_phone' => $user->member?->phone ?? $user->phone,
            'status' => 'open',
        ]);

        return redirect()->route('member.complaints.show', $complaint)
            ->with('success', 'Pengaduan terkirim. Kami akan menindaklanjuti secepatnya.');
    }

    public function show(Request $request, Complaint $complaint): View
    {
        abort_unless($complaint->user_id === $request->user()->id, 403);

        $complaint->load('handledBy');

        return view('member.complaints.show', compact('complaint'));
    }
}
