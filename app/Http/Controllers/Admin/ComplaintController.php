<?php

namespace App\Http\Controllers\Admin;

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
        $complaints = Complaint::with(['user', 'handledBy'])
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->priority, fn ($query, $priority) => $query->where('priority', $priority))
            ->when($request->category, fn ($query, $category) => $query->where('category', $category))
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('complaint_code', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhere('reporter_name', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("CASE status WHEN 'open' THEN 0 WHEN 'in_progress' THEN 1 ELSE 2 END")
            ->orderByRaw("CASE priority WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = Complaint::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.complaints.index', compact('complaints', 'counts'));
    }

    public function show(Complaint $complaint): View
    {
        $complaint->load(['user.member', 'handledBy']);

        return view('admin.complaints.show', compact('complaint'));
    }

    public function respond(Request $request, Complaint $complaint): RedirectResponse
    {
        $data = $request->validate([
            'response' => ['required', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['in_progress', 'resolved', 'closed'])],
            'priority' => ['nullable', Rule::in(array_keys(Complaint::PRIORITIES))],
        ]);

        $complaint->update([
            'response' => $data['response'],
            'status' => $data['status'],
            'priority' => $data['priority'] ?? $complaint->priority,
            'handled_by' => $request->user()->id,
            'resolved_at' => in_array($data['status'], ['resolved', 'closed'], true) ? ($complaint->resolved_at ?? now()) : null,
        ]);

        return back()->with('success', 'Tanggapan pengaduan tersimpan.');
    }
}
