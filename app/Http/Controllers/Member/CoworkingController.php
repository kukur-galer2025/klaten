<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\CoworkingReservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CoworkingController extends Controller
{
    public function index(Request $request): View
    {
        $reservations = CoworkingReservation::where('user_id', $request->user()->id)
            ->latest('reservation_date')
            ->paginate(10);

        return view('member.coworking.index', compact('reservations'));
    }

    public function create(Request $request): View
    {
        $spaces = CoworkingReservation::spaces();

        return view('member.coworking.create', [
            'spaces' => $spaces,
            'selectedSpace' => array_key_exists((string) $request->query('space'), $spaces) ? $request->query('space') : 'hot_desk',
            'openingTime' => config('shelter.coworking.opening_time'),
            'closingTime' => config('shelter.coworking.closing_time'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $spaces = CoworkingReservation::spaces();
        $opening = config('shelter.coworking.opening_time');
        $closing = config('shelter.coworking.closing_time');

        $data = $request->validate([
            'space_type' => ['required', Rule::in(array_keys($spaces))],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i', "after_or_equal:{$opening}"],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time', "before_or_equal:{$closing}"],
            'capacity_needed' => ['required', 'integer', 'min:1'],
            'purpose' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'start_time.after_or_equal' => "Coworking buka mulai pukul {$opening}.",
            'end_time.before_or_equal' => "Coworking tutup pukul {$closing}.",
        ]);

        $space = $spaces[$data['space_type']];

        if ($data['capacity_needed'] > $space['max_people']) {
            throw ValidationException::withMessages(['capacity_needed' => "{$space['label']} maksimal untuk {$space['max_people']} orang."]);
        }

        $start = Carbon::createFromFormat('H:i', $data['start_time']);
        $end = Carbon::createFromFormat('H:i', $data['end_time']);
        $hours = (int) ceil($start->diffInMinutes($end) / 60);
        $startTime = $start->format('H:i:s');
        $endTime = $end->format('H:i:s');

        $reservationDate = Carbon::parse($data['reservation_date'])->toDateString();

        if ($reservationDate === today()->toDateString() && $start->lt(now())) {
            throw ValidationException::withMessages(['start_time' => 'Jam mulai sudah lewat untuk hari ini.']);
        }

        if (! CoworkingReservation::hasAvailability($data['space_type'], $reservationDate, $startTime, $endTime, $data['capacity_needed'])) {
            throw ValidationException::withMessages(['start_time' => 'Slot pada jam tersebut sudah penuh. Silakan pilih jam lain.']);
        }

        $reservation = CoworkingReservation::create([
            ...$data,
            'user_id' => $request->user()->id,
            'reservation_date' => $reservationDate,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'duration_hours' => $hours,
            'total_price' => CoworkingReservation::calculatePrice($data['space_type'], $hours, $data['capacity_needed']),
            'status' => 'pending',
        ]);

        return redirect()->route('member.coworking.show', $reservation)
            ->with('success', 'Reservasi berhasil diajukan. Kami akan mengonfirmasi ketersediaan ruang.');
    }

    public function show(Request $request, CoworkingReservation $reservation): View
    {
        abort_unless($reservation->user_id === $request->user()->id, 403);

        return view('member.coworking.show', compact('reservation'));
    }

    public function cancel(Request $request, CoworkingReservation $reservation): RedirectResponse
    {
        abort_unless($reservation->user_id === $request->user()->id, 403);

        if (! $reservation->isCancellable()) {
            return back()->with('error', 'Reservasi ini tidak dapat dibatalkan.');
        }

        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', 'Reservasi dibatalkan.');
    }

    public function uploadPayment(Request $request, CoworkingReservation $reservation): RedirectResponse
    {
        abort_unless($reservation->user_id === $request->user()->id, 403);

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if (! in_array($reservation->status, ['approved', 'completed'], true) || ! $reservation->awaitsPayment()) {
            return back()->with('error', 'Bukti pembayaran hanya dapat diunggah setelah reservasi disetujui.');
        }

        $reservation->attachPaymentProof($request->file('payment_proof'));

        return back()->with('success', 'Bukti pembayaran terkirim dan akan diverifikasi pengurus.');
    }
}
