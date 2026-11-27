<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Bootcamp;
use App\Models\BootcampRegistration;
use App\Models\Complaint;
use App\Models\CoworkingReservation;
use App\Models\Donation;
use App\Models\FinancialRecord;
use App\Models\Member;
use App\Models\MentoringSession;
use App\Models\NetworkContribution;
use App\Models\NetworkProfile;
use App\Models\Room;
use App\Models\VirtualOffice;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $approved = FinancialRecord::approved();

        $stats = [
            'active_members' => Member::where('status', 'active')->count(),
            'guests_in_house' => Booking::where('status', 'checked_in')->count(),
            'total_beds' => (int) Room::where('is_active', true)->sum('capacity'),
            'active_vo' => VirtualOffice::where('status', 'active')->count(),
            'coworking_today' => CoworkingReservation::where('status', 'approved')->whereDate('reservation_date', today())->count(),
            'monthly_income' => (float) (clone $approved)->where('type', 'income')->whereYear('transaction_date', now()->year)->whereMonth('transaction_date', now()->month)->sum('amount'),
            'monthly_expense' => (float) (clone $approved)->where('type', 'expense')->whereYear('transaction_date', now()->year)->whereMonth('transaction_date', now()->month)->sum('amount'),
        ];

        /** Work queue per division; the view only shows what the signed-in role can act on. */
        $tasks = [
            ['division' => 'singgah', 'label' => 'Verifikasi member', 'count' => Member::where('status', 'pending')->count(), 'route' => route('admin.members.index', ['status' => 'pending']), 'icon' => 'users'],
            ['division' => 'singgah', 'label' => 'Booking menunggu', 'count' => Booking::where('status', 'pending')->count(), 'route' => route('admin.bookings.index', ['status' => 'pending']), 'icon' => 'calendar'],
            ['division' => 'singgah', 'label' => 'Pembayaran singgah', 'count' => Booking::whereIn('status', Booking::BLOCKING_STATUSES)->where('payment_status', 'unpaid')->whereNotNull('payment_proof')->count(), 'route' => route('admin.bookings.index', ['payment' => 'unpaid']), 'icon' => 'receipt'],
            ['division' => 'produktif', 'label' => 'Pengajuan virtual office', 'count' => VirtualOffice::where('status', 'pending')->count(), 'route' => route('admin.virtual-offices.index', ['status' => 'pending']), 'icon' => 'building'],
            ['division' => 'produktif', 'label' => 'Reservasi coworking', 'count' => CoworkingReservation::where('status', 'pending')->count(), 'route' => route('admin.coworking.index', ['status' => 'pending']), 'icon' => 'desk'],
            ['division' => 'bootcamp', 'label' => 'Pendaftar bootcamp', 'count' => BootcampRegistration::where('status', 'pending')->count(), 'route' => route('admin.bootcamps.index'), 'icon' => 'academic'],
            ['division' => 'keuangan', 'label' => 'Donasi perlu verifikasi', 'count' => Donation::where('status', 'pending')->count(), 'route' => route('admin.donations.index', ['status' => 'pending']), 'icon' => 'heart'],
            ['division' => 'approver', 'label' => 'Persetujuan keuangan', 'count' => FinancialRecord::where('status', 'pending')->count(), 'route' => route('admin.financial.index', ['status' => 'pending']), 'icon' => 'shield'],
            ['division' => 'jejaring', 'label' => 'Pendaftar jejaring', 'count' => NetworkProfile::where('status', 'pending')->count(), 'route' => route('admin.network.index', ['status' => 'pending']), 'icon' => 'link'],
            ['division' => 'bootcamp', 'label' => 'Permintaan mentoring', 'count' => MentoringSession::where('status', 'requested')->count(), 'route' => route('admin.mentoring.index', ['status' => 'requested']), 'icon' => 'bulb'],
            ['division' => 'pelayanan', 'label' => 'Pengaduan baru', 'count' => Complaint::where('status', 'open')->count(), 'route' => route('admin.complaints.index', ['status' => 'open']), 'icon' => 'alert'],
        ];

        $targets = config('shelter.targets');

        $impact = [
            ['label' => 'Penerima manfaat rumah singgah', 'value' => Booking::whereIn('status', ['checked_in', 'checked_out'])->distinct()->count('user_id'), 'target' => $targets['shelter_beneficiaries'], 'color' => 'bg-brick-500'],
            ['label' => 'Usaha pengguna virtual office', 'value' => VirtualOffice::whereIn('status', ['active', 'expired'])->distinct()->count('user_id'), 'target' => $targets['virtual_office_businesses'], 'color' => 'bg-gold-400'],
            ['label' => 'Anggota coworking', 'value' => CoworkingReservation::whereIn('status', ['approved', 'completed'])->distinct()->count('user_id'), 'target' => $targets['coworking_members'], 'color' => 'bg-sage-500'],
            ['label' => 'Peserta bootcamp', 'value' => BootcampRegistration::whereIn('status', Bootcamp::SEAT_STATUSES)->count(), 'target' => $targets['bootcamp_participants'], 'color' => 'bg-navy-700'],
        ];

        $fundBalances = collect(FinancialRecord::FUND_CATEGORIES)->map(function (string $label, string $key): array {
            $income = (float) FinancialRecord::approved()->where('fund_category', $key)->where('type', 'income')->sum('amount');
            $expense = (float) FinancialRecord::approved()->where('fund_category', $key)->where('type', 'expense')->sum('amount');

            return ['label' => $label, 'balance' => $income - $expense, 'income' => $income];
        });

        $activeNetwork = NetworkProfile::active()->selectRaw('type, COUNT(*) as total')->groupBy('type')->pluck('total', 'type');

        $network = [
            'mentor' => (int) ($activeNetwork['mentor'] ?? 0),
            'relawan' => (int) ($activeNetwork['relawan'] ?? 0),
            'mitra' => (int) ($activeNetwork['mitra'] ?? 0),
            'alumni' => BootcampRegistration::where('status', 'completed')->distinct()->count('user_id'),
            'hours' => (float) NetworkContribution::sum('hours'),
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'network' => $network,
            'tasks' => $tasks,
            'impact' => $impact,
            'fundBalances' => $fundBalances,
            'recentBookings' => Booking::with(['user', 'room'])->latest()->take(6)->get(),
            'recentComplaints' => Complaint::whereIn('status', ['open', 'in_progress'])->latest()->take(5)->get(),
            'upcomingBootcamps' => Bootcamp::withCount('approvedRegistrations')->whereIn('status', ['open', 'full'])->orderBy('start_date')->take(3)->get(),
        ]);
    }
}
