<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Bootcamp;
use App\Models\BootcampRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BootcampController extends Controller
{
    public function index(Request $request): View
    {
        $registrations = BootcampRegistration::with('bootcamp')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $openBootcamps = Bootcamp::where('status', 'open')
            ->whereDate('start_date', '>=', today())
            ->whereNotIn('id', $registrations->pluck('bootcamp_id'))
            ->orderBy('start_date')
            ->take(6)
            ->get();

        return view('member.bootcamp.index', compact('registrations', 'openBootcamps'));
    }

    public function register(Request $request, Bootcamp $bootcamp): RedirectResponse
    {
        $data = $request->validate([
            'motivation' => ['required', 'string', 'min:20', 'max:2000'],
        ], [
            'motivation.min' => 'Ceritakan motivasi Anda minimal 20 karakter.',
        ]);

        $existing = BootcampRegistration::where('bootcamp_id', $bootcamp->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($existing && $existing->status !== 'cancelled') {
            return back()->with('error', 'Anda sudah terdaftar di bootcamp ini.');
        }

        if (! $bootcamp->isOpenForRegistration()) {
            return back()->with('error', 'Pendaftaran bootcamp ini sudah ditutup atau kuota penuh.');
        }

        // A cancelled registration is reused because of the unique (bootcamp_id, user_id) index.
        $existing?->delete();

        BootcampRegistration::create([
            'bootcamp_id' => $bootcamp->id,
            'user_id' => $request->user()->id,
            'motivation' => $data['motivation'],
            'fee_paid' => $bootcamp->registrationFee(),
            'status' => 'pending',
        ]);

        return redirect()->route('member.bootcamp.index')
            ->with('success', "Pendaftaran \"{$bootcamp->title}\" terkirim. Kami akan mengabari hasil seleksi.");
    }

    public function cancelRegistration(Request $request, BootcampRegistration $registration): RedirectResponse
    {
        abort_unless($registration->user_id === $request->user()->id, 403);

        if (! $registration->isCancellable()) {
            return back()->with('error', 'Pendaftaran ini tidak dapat dibatalkan.');
        }

        $registration->update(['status' => 'cancelled']);

        return back()->with('success', 'Pendaftaran bootcamp dibatalkan.');
    }

    public function uploadPayment(Request $request, BootcampRegistration $registration): RedirectResponse
    {
        abort_unless($registration->user_id === $request->user()->id, 403);

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if ($registration->status !== 'approved' || ! $registration->awaitsPayment()) {
            return back()->with('error', 'Bukti pembayaran hanya dapat diunggah setelah pendaftaran diterima.');
        }

        $registration->attachPaymentProof($request->file('payment_proof'));

        return back()->with('success', 'Bukti pembayaran terkirim dan akan diverifikasi pengurus.');
    }
}
