<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = Booking::with(['user', 'room'])
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->payment === 'unpaid', fn ($query) => $query->where('payment_status', 'unpaid')->whereIn('status', Booking::BLOCKING_STATUSES))
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = Booking::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.bookings.index', compact('bookings', 'counts'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user.member', 'room', 'approvedBy']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya booking berstatus menunggu yang dapat disetujui.');
        }

        if (! $booking->room->hasAvailabilityBetween($booking->check_in, $booking->check_out, $booking->id)) {
            return back()->with('error', 'Kamar sudah penuh pada tanggal tersebut. Tolak booking atau tawarkan kamar lain.');
        }

        $booking->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Booking disetujui.');
    }

    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        if (! in_array($booking->status, ['pending', 'approved'], true)) {
            return back()->with('error', 'Booking ini tidak dapat ditolak.');
        }

        $booking->update(['status' => 'rejected', 'rejection_reason' => $data['reason']]);

        return back()->with('success', 'Booking ditolak.');
    }

    public function checkin(Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'approved') {
            return back()->with('error', 'Check-in hanya untuk booking yang sudah disetujui.');
        }

        $booking->update(['status' => 'checked_in']);
        $booking->room->refreshOccupancy();

        return back()->with('success', 'Tamu berhasil check-in.');
    }

    public function checkout(Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'checked_in') {
            return back()->with('error', 'Check-out hanya untuk tamu yang sedang menginap.');
        }

        $booking->update(['status' => 'checked_out']);
        $booking->room->refreshOccupancy();

        return back()->with('success', 'Tamu berhasil check-out.');
    }

    public function payment(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate(['action' => ['required', Rule::in(['confirm', 'waive'])]]);

        if (! $booking->awaitsPayment()) {
            return back()->with('error', 'Pembayaran booking ini sudah diselesaikan.');
        }

        if ($data['action'] === 'waive') {
            $booking->waivePayment();

            return back()->with('success', 'Biaya dibebaskan (subsidi dana sosial).');
        }

        $booking->confirmPayment($request->user());

        return back()->with('success', 'Pembayaran dikonfirmasi dan dicatat ke Dana Sosial.');
    }
}
