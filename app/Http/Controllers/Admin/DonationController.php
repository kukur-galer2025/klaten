<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function index(Request $request): View
    {
        $donations = Donation::with(['confirmedBy'])
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->type, fn ($query, $type) => $query->where('type', $type))
            ->when($request->fund, fn ($query, $fund) => $query->where('fund_category', $fund))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $confirmedByFund = Donation::where('status', 'confirmed')
            ->selectRaw('fund_category, SUM(amount) as total')
            ->groupBy('fund_category')
            ->pluck('total', 'fund_category');

        return view('admin.donations.index', [
            'donations' => $donations,
            'confirmedByFund' => $confirmedByFund,
            'totalConfirmed' => $confirmedByFund->sum(),
            'pendingCount' => Donation::where('status', 'pending')->count(),
            'pendingAmount' => Donation::where('status', 'pending')->sum('amount'),
        ]);
    }

    public function create(): View
    {
        return view('admin.donations.create');
    }

    /**
     * Record an offline donation that the finance team has already received.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'donor_name' => ['required', 'string', 'max:255'],
            'donor_email' => ['nullable', 'email', 'max:255'],
            'donor_phone' => ['nullable', 'string', 'max:20'],
            'type' => ['required', Rule::in(array_keys(Donation::TYPES))],
            'amount' => ['required', 'numeric', 'min:1000'],
            'fund_category' => ['required', Rule::in(array_keys(Donation::FUND_CATEGORIES))],
            'payment_method' => ['required', Rule::in(array_keys(Donation::PAYMENT_METHODS))],
            'donated_at' => ['required', 'date', 'before_or_equal:today'],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $data['is_anonymous'] = $request->boolean('is_anonymous');
        $data['status'] = 'pending';

        if ($request->hasFile('payment_proof')) {
            $data['payment_proof'] = $request->file('payment_proof')->store('donations', 'local');
        }

        $donation = Donation::create($data);
        $donation->confirm($request->user());

        return redirect()->route('admin.donations.show', $donation)->with('success', 'Donasi dicatat dan masuk ke buku kas '.$donation->fundCategoryLabel().'.');
    }

    public function show(Donation $donation): View
    {
        $donation->load(['user', 'confirmedBy', 'financialRecord']);

        return view('admin.donations.show', compact('donation'));
    }

    public function confirm(Request $request, Donation $donation): RedirectResponse
    {
        if ($donation->status !== 'pending') {
            return back()->with('error', 'Donasi ini sudah diproses.');
        }

        $donation->confirm($request->user());

        return back()->with('success', 'Donasi dikonfirmasi dan dicatat ke '.$donation->fundCategoryLabel().'.');
    }

    public function reject(Request $request, Donation $donation): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        if ($donation->status !== 'pending') {
            return back()->with('error', 'Donasi ini sudah diproses.');
        }

        $donation->update([
            'status' => 'rejected',
            'confirmed_by' => $request->user()->id,
            'notes' => trim(($donation->notes ? $donation->notes."\n" : '').'Ditolak: '.$data['reason']),
        ]);

        return back()->with('success', 'Donasi ditandai ditolak.');
    }

    public function destroy(Donation $donation): RedirectResponse
    {
        if ($donation->status === 'confirmed') {
            return back()->with('error', 'Donasi terkonfirmasi sudah tercatat di buku kas dan tidak dapat dihapus.');
        }

        $donation->delete();

        return redirect()->route('admin.donations.index')->with('success', 'Data donasi dihapus.');
    }
}
