<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $members = Member::with('user')
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->type, fn ($query, $type) => $query->where('member_type', $type))
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('full_name', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = Member::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.members.index', compact('members', 'counts'));
    }

    public function show(Member $member): View
    {
        $member->load([
            'user.virtualOffices',
            'user.coworkingReservations' => fn ($query) => $query->latest('reservation_date')->take(5),
            'user.bootcampRegistrations.bootcamp',
            'bookings' => fn ($query) => $query->with('room')->latest()->take(5),
            'verifiedBy',
        ]);

        return view('admin.members.show', compact('member'));
    }

    public function edit(Member $member): View
    {
        return view('admin.members.edit', ['member' => $member, 'memberTypes' => Member::MEMBER_TYPES]);
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $member->update($request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16', Rule::unique('members', 'nik')->ignore($member->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'origin_city' => ['nullable', 'string', 'max:255'],
            'current_city' => ['nullable', 'string', 'max:255'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
            'member_type' => ['required', Rule::in(array_keys(Member::MEMBER_TYPES))],
            'status' => ['required', Rule::in(array_keys(Member::STATUS_LABELS))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]));

        return redirect()->route('admin.members.show', $member)->with('success', 'Data member diperbarui.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        $member->delete();

        return redirect()->route('admin.members.index')->with('success', 'Data member dihapus.');
    }

    public function verify(Request $request, Member $member): RedirectResponse
    {
        $member->update([
            'status' => 'active',
            'joined_at' => $member->joined_at ?? today(),
            'verified_by' => $request->user()->id,
            'notes' => null,
        ]);

        return back()->with('success', "{$member->full_name} resmi menjadi member aktif.");
    }

    public function reject(Request $request, Member $member): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        $member->update(['status' => 'rejected', 'notes' => $data['reason'], 'verified_by' => $request->user()->id]);

        return back()->with('success', 'Pendaftaran member ditolak. Member dapat memperbaiki data lalu mengirim ulang.');
    }
}
