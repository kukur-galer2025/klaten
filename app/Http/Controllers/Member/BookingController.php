<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = Booking::with('room')
            ->where('user_id', $request->user()->id)
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('member.bookings.index', compact('bookings'));
    }

    public function create(Request $request): View
    {
        $rooms = Room::bookable()->orderBy('room_number')->get();
        $selectedRoom = $rooms->firstWhere('id', (int) $request->query('room'));

        return view('member.bookings.create', compact('rooms', 'selectedRoom'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'room_id' => ['required', Rule::exists('rooms', 'id')->whereNull('deleted_at')],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'duration_type' => ['required', Rule::in(['night', 'month'])],
            'purpose' => ['required', Rule::in(array_keys(Booking::PURPOSES))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $room = Room::findOrFail($data['room_id']);
        $checkIn = Carbon::parse($data['check_in'])->startOfDay();
        $checkOut = Carbon::parse($data['check_out'])->startOfDay();
        $days = (int) $checkIn->diffInDays($checkOut);

        if (! $room->isBookable()) {
            throw ValidationException::withMessages(['room_id' => 'Kamar ini sedang tidak dapat dipesan.']);
        }

        if (! $room->hasAvailabilityBetween($checkIn, $checkOut)) {
            throw ValidationException::withMessages(['check_in' => 'Kamar sudah penuh pada tanggal tersebut. Silakan pilih tanggal atau kamar lain.']);
        }

        $hasOverlap = Booking::where('user_id', $request->user()->id)
            ->whereIn('status', ['pending', 'approved', 'checked_in'])
            ->whereDate('check_in', '<', $checkOut->toDateString())
            ->whereDate('check_out', '>', $checkIn->toDateString())
            ->exists();

        if ($hasOverlap) {
            throw ValidationException::withMessages(['check_in' => 'Anda sudah memiliki booking aktif pada rentang tanggal ini.']);
        }

        $totalPrice = $data['duration_type'] === 'night'
            ? (float) $room->price_per_night * $days
            : (float) $room->price_per_month * max(1, (int) ceil($days / 30));

        $booking = Booking::create([
            ...$data,
            'user_id' => $request->user()->id,
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkOut->toDateString(),
            'duration_days' => $days,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return redirect()->route('member.bookings.show', $booking)
            ->with('success', 'Booking berhasil diajukan! Tim kami akan segera memproses permintaan Anda.');
    }

    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $booking->load('room', 'approvedBy');

        return view('member.bookings.show', compact('booking'));
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if (! $booking->isCancellable()) {
            return back()->with('error', 'Booking ini tidak dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }

    public function uploadPayment(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if (! in_array($booking->status, ['approved', 'checked_in', 'checked_out'], true) || ! $booking->awaitsPayment()) {
            return back()->with('error', 'Bukti pembayaran hanya dapat diunggah untuk booking yang sudah disetujui dan belum lunas.');
        }

        $booking->attachPaymentProof($request->file('payment_proof'));

        return back()->with('success', 'Bukti pembayaran terkirim dan akan diverifikasi pengurus.');
    }
}
