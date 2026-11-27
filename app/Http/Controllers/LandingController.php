<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Bootcamp;
use App\Models\BootcampRegistration;
use App\Models\Complaint;
use App\Models\CoworkingReservation;
use App\Models\Donation;
use App\Models\Member;
use App\Models\Room;
use App\Models\VirtualOffice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        return view('landing.index', [
            'bootcamps' => Bootcamp::whereIn('status', ['open', 'ongoing'])->orderBy('start_date')->take(3)->get(),
            'rooms' => Room::bookable()->orderBy('price_per_night')->take(3)->get(),
            'impact' => $this->impactNumbers(),
            'fundTotals' => $this->confirmedDonationsByFund(),
        ]);
    }

    public function about(): View
    {
        return view('landing.about', ['impact' => $this->impactNumbers()]);
    }

    public function services(): View
    {
        return view('landing.services');
    }

    public function shelterPage(): View
    {
        $rooms = Room::where('is_active', true)->orderBy('room_number')->get();

        return view('landing.shelter', compact('rooms'));
    }

    public function virtualOfficePage(): View
    {
        return view('landing.virtual-office', ['plans' => VirtualOffice::plans()]);
    }

    public function coworkingPage(): View
    {
        return view('landing.coworking', [
            'spaces' => CoworkingReservation::spaces(),
            'openingTime' => config('shelter.coworking.opening_time'),
            'closingTime' => config('shelter.coworking.closing_time'),
        ]);
    }

    public function bootcampPage(Request $request): View
    {
        $bootcamps = Bootcamp::whereIn('status', ['open', 'full', 'ongoing'])
            ->when($request->category, fn ($query, $category) => $query->where('category', $category))
            ->orderBy('start_date')
            ->paginate(9)
            ->withQueryString();

        return view('landing.bootcamp', compact('bootcamps'));
    }

    public function bootcampDetail(Request $request, string $slug): View
    {
        $bootcamp = Bootcamp::where('slug', $slug)->where('status', '!=', 'draft')->firstOrFail();

        $registration = $request->user()
            ? $bootcamp->registrations()->where('user_id', $request->user()->id)->first()
            : null;

        return view('landing.bootcamp-detail', compact('bootcamp', 'registration'));
    }

    public function donationPage(): View
    {
        return view('landing.donation', [
            'recentDonors' => Donation::where('status', 'confirmed')->latest('donated_at')->take(8)->get(),
            'totalDonations' => Donation::where('status', 'confirmed')->sum('amount'),
            'donorCount' => Donation::where('status', 'confirmed')->count(),
            'fundTotals' => $this->confirmedDonationsByFund(),
        ]);
    }

    public function submitDonation(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'donor_name' => ['required', 'string', 'max:255'],
            'donor_email' => ['nullable', 'email', 'max:255'],
            'donor_phone' => ['nullable', 'string', 'max:20'],
            'type' => ['required', Rule::in(array_keys(Donation::TYPES))],
            'amount' => ['required', 'numeric', 'min:10000', 'max:10000000000'],
            'fund_category' => ['required', Rule::in(array_keys(Donation::FUND_CATEGORIES))],
            'payment_method' => ['required', Rule::in(array_keys(Donation::PAYMENT_METHODS))],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'is_anonymous' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'amount.min' => 'Nominal donasi minimal Rp10.000.',
        ]);

        $data['is_anonymous'] = $request->boolean('is_anonymous');
        $data['donated_at'] = today()->toDateString();
        $data['status'] = 'pending';
        $data['user_id'] = $request->user()?->id;

        if ($request->hasFile('payment_proof')) {
            $data['payment_proof'] = $request->file('payment_proof')->store('donations', 'local');
        }

        $donation = Donation::create($data);

        return redirect()->route('donation')->with(
            'success',
            "Terima kasih! Donasi {$donation->donation_code} sedang diverifikasi tim keuangan."
        );
    }

    public function complaintPage(): View
    {
        return view('landing.complaint');
    }

    public function submitComplaint(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'reporter_name' => ['required', 'string', 'max:255'],
            'reporter_email' => ['nullable', 'email', 'max:255', 'required_without:reporter_phone'],
            'reporter_phone' => ['nullable', 'string', 'max:20'],
            'category' => ['required', Rule::in(array_keys(Complaint::CATEGORIES))],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'priority' => ['required', Rule::in(array_keys(Complaint::PRIORITIES))],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'reporter_email.required_without' => 'Isi email atau nomor telepon agar kami dapat menghubungi Anda.',
        ]);

        $data['user_id'] = $request->user()?->id;
        $data['status'] = 'open';

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('complaints', 'local');
        }

        $complaint = Complaint::create($data);

        return redirect()->route('complaint.public')->with(
            'success',
            "Pengaduan {$complaint->complaint_code} terkirim. Simpan kode ini untuk menanyakan tindak lanjut."
        );
    }

    public function contact(): View
    {
        return view('landing.contact');
    }

    /**
     * Live progress figures toward the 5-year targets.
     *
     * @return array{members: int, shelter: int, virtual_office: int, bootcamp: int}
     */
    private function impactNumbers(): array
    {
        return [
            'members' => Member::where('status', 'active')->count(),
            'shelter' => Booking::whereIn('status', ['checked_in', 'checked_out'])->distinct()->count('user_id'),
            'virtual_office' => VirtualOffice::where('status', 'active')->count(),
            'bootcamp' => BootcampRegistration::whereIn('status', Bootcamp::SEAT_STATUSES)->count(),
        ];
    }

    /**
     * @return array<string, float>
     */
    private function confirmedDonationsByFund(): array
    {
        $totals = Donation::where('status', 'confirmed')
            ->selectRaw('fund_category, SUM(amount) as total')
            ->groupBy('fund_category')
            ->pluck('total', 'fund_category');

        return collect(Donation::FUND_CATEGORIES)
            ->map(fn (string $label, string $key): float => (float) ($totals[$key] ?? 0))
            ->all();
    }
}
