<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VirtualOffice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VirtualOfficeController extends Controller
{
    public function index(Request $request): View
    {
        $virtualOffices = VirtualOffice::with('user')
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->plan, fn ($query, $plan) => $query->where('plan', $plan))
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('business_name', 'like', "%{$search}%")
                        ->orWhere('registration_code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = VirtualOffice::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.virtual-offices.index', compact('virtualOffices', 'counts'));
    }

    public function show(VirtualOffice $virtualOffice): View
    {
        $virtualOffice->load('user.member');

        return view('admin.virtual-offices.show', compact('virtualOffice'));
    }

    public function approve(Request $request, VirtualOffice $virtualOffice): RedirectResponse
    {
        $data = $request->validate(['start_date' => ['required', 'date']]);

        if ($virtualOffice->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan berstatus menunggu yang dapat disetujui.');
        }

        $start = Carbon::parse($data['start_date']);

        $virtualOffice->update([
            'status' => 'active',
            'start_date' => $start->toDateString(),
            'end_date' => $start->copy()->addMonthsNoOverflow($virtualOffice->duration_months)->subDay()->toDateString(),
        ]);

        return back()->with('success', 'Virtual office diaktifkan.');
    }

    public function reject(Request $request, VirtualOffice $virtualOffice): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        if ($virtualOffice->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan berstatus menunggu yang dapat ditolak.');
        }

        $virtualOffice->update(['status' => 'rejected', 'notes' => $data['reason']]);

        return back()->with('success', 'Pengajuan virtual office ditolak.');
    }

    public function suspend(Request $request, VirtualOffice $virtualOffice): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        if ($virtualOffice->status !== 'active') {
            return back()->with('error', 'Hanya virtual office aktif yang dapat ditangguhkan.');
        }

        $virtualOffice->update(['status' => 'suspended', 'notes' => $data['reason']]);

        return back()->with('success', 'Virtual office ditangguhkan.');
    }

    public function activate(VirtualOffice $virtualOffice): RedirectResponse
    {
        if ($virtualOffice->status !== 'suspended') {
            return back()->with('error', 'Hanya virtual office yang ditangguhkan yang dapat diaktifkan kembali.');
        }

        $virtualOffice->update(['status' => 'active']);

        return back()->with('success', 'Virtual office aktif kembali.');
    }

    public function payment(Request $request, VirtualOffice $virtualOffice): RedirectResponse
    {
        $data = $request->validate(['action' => ['required', Rule::in(['confirm', 'waive'])]]);

        if (! $virtualOffice->awaitsPayment()) {
            return back()->with('error', 'Pembayaran sudah diselesaikan.');
        }

        if ($data['action'] === 'waive') {
            $virtualOffice->waivePayment();

            return back()->with('success', 'Biaya virtual office dibebaskan.');
        }

        $virtualOffice->confirmPayment($request->user());

        return back()->with('success', 'Pembayaran dikonfirmasi dan dicatat sebagai pendapatan Layanan Produktif.');
    }
}
