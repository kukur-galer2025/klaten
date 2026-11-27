<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\VirtualOffice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VirtualOfficeController extends Controller
{
    public function index(Request $request): View
    {
        $virtualOffices = VirtualOffice::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('member.virtual-offices.index', compact('virtualOffices'));
    }

    public function create(Request $request): View
    {
        return view('member.virtual-offices.create', [
            'plans' => VirtualOffice::plans(),
            'durations' => config('shelter.virtual_office.durations'),
            'selectedPlan' => array_key_exists((string) $request->query('plan'), VirtualOffice::plans()) ? $request->query('plan') : 'standard',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'business_type' => ['nullable', 'string', 'max:255'],
            'business_description' => ['nullable', 'string', 'max:2000'],
            'nib' => ['nullable', 'string', 'max:30'],
            'npwp' => ['nullable', 'string', 'max:30'],
            'plan' => ['required', Rule::in(array_keys(VirtualOffice::plans()))],
            'duration_months' => ['required', 'integer', Rule::in(config('shelter.virtual_office.durations'))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $plan = VirtualOffice::plans()[$data['plan']];

        $virtualOffice = VirtualOffice::create([
            ...$data,
            'user_id' => $request->user()->id,
            'monthly_fee' => $plan['monthly_fee'],
            'total_price' => $plan['monthly_fee'] * $data['duration_months'],
            'services_included' => $plan['services'],
            'status' => 'pending',
        ]);

        return redirect()->route('member.virtual-offices.show', $virtualOffice)
            ->with('success', 'Pengajuan virtual office terkirim. Tim kami akan meninjau data usaha Anda.');
    }

    public function show(Request $request, VirtualOffice $virtualOffice): View
    {
        abort_unless($virtualOffice->user_id === $request->user()->id, 403);

        return view('member.virtual-offices.show', compact('virtualOffice'));
    }

    public function uploadPayment(Request $request, VirtualOffice $virtualOffice): RedirectResponse
    {
        abort_unless($virtualOffice->user_id === $request->user()->id, 403);

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if ($virtualOffice->status !== 'active' || ! $virtualOffice->awaitsPayment()) {
            return back()->with('error', 'Bukti pembayaran hanya dapat diunggah setelah pengajuan disetujui.');
        }

        $virtualOffice->attachPaymentProof($request->file('payment_proof'));

        return back()->with('success', 'Bukti pembayaran terkirim dan akan diverifikasi pengurus.');
    }
}
