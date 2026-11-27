<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoworkingReservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CoworkingController extends Controller
{
    public function index(Request $request): View
    {
        $reservations = CoworkingReservation::with('user')
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->space, fn ($query, $space) => $query->where('space_type', $space))
            ->when($request->date, fn ($query, $date) => $query->whereDate('reservation_date', $date))
            ->latest('reservation_date')
            ->orderBy('start_time')
            ->paginate(15)
            ->withQueryString();

        $counts = CoworkingReservation::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        $today = CoworkingReservation::with('user')
            ->where('status', 'approved')
            ->whereDate('reservation_date', today())
            ->orderBy('start_time')
            ->get();

        return view('admin.coworking.index', [
            'reservations' => $reservations,
            'counts' => $counts,
            'today' => $today,
            'spaces' => CoworkingReservation::spaces(),
        ]);
    }

    public function show(CoworkingReservation $reservation): View
    {
        $reservation->load('user.member');

        return view('admin.coworking.show', compact('reservation'));
    }

    public function approve(CoworkingReservation $reservation): RedirectResponse
    {
        if ($reservation->status !== 'pending') {
            return back()->with('error', 'Hanya reservasi berstatus menunggu yang dapat disetujui.');
        }

        $isAvailable = CoworkingReservation::hasAvailability(
            $reservation->space_type,
            $reservation->reservation_date->toDateString(),
            $reservation->start_time,
            $reservation->end_time,
            $reservation->capacity_needed,
            $reservation->id,
        );

        if (! $isAvailable) {
            return back()->with('error', 'Slot sudah penuh oleh reservasi lain yang disetujui.');
        }

        $reservation->update(['status' => 'approved']);

        return back()->with('success', 'Reservasi disetujui.');
    }

    public function reject(Request $request, CoworkingReservation $reservation): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        if (! in_array($reservation->status, ['pending', 'approved'], true)) {
            return back()->with('error', 'Reservasi ini tidak dapat ditolak.');
        }

        $reservation->update(['status' => 'rejected', 'notes' => $data['reason']]);

        return back()->with('success', 'Reservasi ditolak.');
    }

    public function complete(CoworkingReservation $reservation): RedirectResponse
    {
        if ($reservation->status !== 'approved') {
            return back()->with('error', 'Hanya reservasi yang disetujui yang dapat diselesaikan.');
        }

        $reservation->update(['status' => 'completed']);

        return back()->with('success', 'Reservasi ditandai selesai.');
    }

    public function payment(Request $request, CoworkingReservation $reservation): RedirectResponse
    {
        $data = $request->validate(['action' => ['required', Rule::in(['confirm', 'waive'])]]);

        if (! $reservation->awaitsPayment()) {
            return back()->with('error', 'Pembayaran sudah diselesaikan.');
        }

        if ($data['action'] === 'waive') {
            $reservation->waivePayment();

            return back()->with('success', 'Biaya reservasi dibebaskan.');
        }

        $reservation->confirmPayment($request->user());

        return back()->with('success', 'Pembayaran dikonfirmasi dan dicatat sebagai pendapatan Layanan Produktif.');
    }
}
