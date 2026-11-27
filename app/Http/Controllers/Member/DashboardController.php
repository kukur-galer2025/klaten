<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Bootcamp;
use App\Models\BootcampRegistration;
use App\Models\CoworkingReservation;
use App\Models\VirtualOffice;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'bookings' => Booking::where('user_id', $user->id)->count(),
            'virtual_offices' => VirtualOffice::where('user_id', $user->id)->where('status', 'active')->count(),
            'coworking' => CoworkingReservation::where('user_id', $user->id)->whereIn('status', ['approved', 'completed'])->count(),
            'bootcamps' => BootcampRegistration::where('user_id', $user->id)->whereIn('status', Bootcamp::SEAT_STATUSES)->count(),
        ];

        $activeBooking = Booking::with('room')
            ->where('user_id', $user->id)
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->orderBy('check_in')
            ->first();

        $unpaidCount = collect([
            Booking::where('user_id', $user->id)->whereIn('status', ['approved', 'checked_in'])->where('payment_status', 'unpaid')->count(),
            VirtualOffice::where('user_id', $user->id)->whereIn('status', ['pending', 'active'])->where('payment_status', 'unpaid')->count(),
            CoworkingReservation::where('user_id', $user->id)->where('status', 'approved')->where('payment_status', 'unpaid')->count(),
            BootcampRegistration::where('user_id', $user->id)->whereIn('status', ['pending', 'approved'])->where('payment_status', 'unpaid')->count(),
        ])->sum();

        $upcomingReservations = CoworkingReservation::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('reservation_date', '>=', today())
            ->orderBy('reservation_date')
            ->take(3)
            ->get();

        $upcomingBootcamps = BootcampRegistration::with('bootcamp')
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->whereHas('bootcamp', fn ($query) => $query->whereDate('start_date', '>=', today()))
            ->latest()
            ->take(3)
            ->get();

        $recentBookings = Booking::with('room')->where('user_id', $user->id)->latest()->take(4)->get();

        return view('member.dashboard', [
            'member' => $user->member,
            'stats' => $stats,
            'activeBooking' => $activeBooking,
            'unpaidCount' => $unpaidCount,
            'upcomingReservations' => $upcomingReservations,
            'upcomingBootcamps' => $upcomingBootcamps,
            'recentBookings' => $recentBookings,
        ]);
    }
}
