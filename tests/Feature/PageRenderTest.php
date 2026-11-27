<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Bootcamp;
use App\Models\BootcampRegistration;
use App\Models\Complaint;
use App\Models\CoworkingReservation;
use App\Models\Donation;
use App\Models\FinancialRecord;
use App\Models\MentoringSession;
use App\Models\NetworkContribution;
use App\Models\NetworkProfile;
use App\Models\Room;
use App\Models\User;
use App\Models\VirtualOffice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Smoke test: every screen renders with realistic data, so Blade errors surface in CI.
 */
class PageRenderTest extends TestCase
{
    use RefreshDatabase;

    private User $member;

    private Booking $booking;

    private VirtualOffice $virtualOffice;

    private CoworkingReservation $reservation;

    private Bootcamp $bootcamp;

    private Complaint $complaint;

    private Donation $donation;

    private FinancialRecord $record;

    private NetworkProfile $mentor;

    private NetworkProfile $partner;

    private MentoringSession $mentoringSession;

    protected function setUp(): void
    {
        parent::setUp();

        $this->member = $this->activeMember();
        $room = Room::factory()->create();
        $this->booking = Booking::factory()->approved()->for($this->member)->for($room)->create();
        $this->virtualOffice = VirtualOffice::factory()->for($this->member)->create(['status' => 'active', 'start_date' => today(), 'end_date' => today()->addMonths(3)]);
        $this->reservation = CoworkingReservation::factory()->for($this->member)->create(['status' => 'approved', 'reservation_date' => today()]);
        $this->bootcamp = Bootcamp::factory()->paid()->create(['syllabus' => "Materi satu\nMateri dua"]);
        BootcampRegistration::create(['bootcamp_id' => $this->bootcamp->id, 'user_id' => $this->member->id, 'motivation' => 'Belajar', 'fee_paid' => 150000, 'status' => 'approved']);
        $this->complaint = Complaint::create(['user_id' => $this->member->id, 'reporter_name' => 'Budi', 'category' => 'fasilitas', 'subject' => 'AC mati', 'description' => 'AC kamar mati', 'priority' => 'high', 'status' => 'open']);
        $this->donation = Donation::factory()->create();
        $this->record = FinancialRecord::factory()->create();
        Donation::factory()->create()->confirm($this->userWithRole('staff_keuangan'));

        $this->mentor = NetworkProfile::factory()->active()->create(['share_contact' => true]);
        $this->partner = NetworkProfile::factory()->partner()->active()->create();
        NetworkProfile::factory()->volunteer()->active()->create();
        NetworkContribution::factory()->for($this->partner, 'profile')->create();
        $this->mentoringSession = MentoringSession::factory()->scheduled()->for($this->member)->create(['network_profile_id' => $this->mentor->id]);
    }

    public function test_public_pages_render(): void
    {
        foreach ([
            route('home'), route('about'), route('services'), route('services.shelter'), route('services.vo'),
            route('services.coworking'), route('services.bootcamp'), route('bootcamp.detail', $this->bootcamp->slug),
            route('donation'), route('complaint.public'), route('contact'), route('login'), route('register'),
            route('network'), route('network', ['sebagai' => 'mitra']),
            route('password.request'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_member_pages_render(): void
    {
        $this->actingAs($this->member);

        foreach ([
            route('member.dashboard'), route('member.profile.edit'), route('profile.edit'),
            route('member.bookings.index'), route('member.bookings.create'), route('member.bookings.show', $this->booking),
            route('member.virtual-offices.index'), route('member.virtual-offices.create'), route('member.virtual-offices.show', $this->virtualOffice),
            route('member.coworking.index'), route('member.coworking.create'), route('member.coworking.show', $this->reservation),
            route('member.bootcamp.index'), route('bootcamp.detail', $this->bootcamp->slug),
            route('member.complaints.index'), route('member.complaints.create'), route('member.complaints.show', $this->complaint),
            route('member.network.index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_pages_render(): void
    {
        $this->actingAs($this->userWithRole('super_admin'));

        foreach ([
            route('admin.dashboard'), route('profile.edit'),
            route('admin.members.index'), route('admin.members.show', $this->member->member), route('admin.members.edit', $this->member->member),
            route('admin.rooms.index'), route('admin.rooms.create'), route('admin.rooms.show', $this->booking->room), route('admin.rooms.edit', $this->booking->room),
            route('admin.bookings.index'), route('admin.bookings.show', $this->booking),
            route('admin.virtual-offices.index'), route('admin.virtual-offices.show', $this->virtualOffice),
            route('admin.coworking.index'), route('admin.coworking.show', $this->reservation),
            route('admin.bootcamps.index'), route('admin.bootcamps.create'), route('admin.bootcamps.show', $this->bootcamp), route('admin.bootcamps.edit', $this->bootcamp),
            route('admin.donations.index'), route('admin.donations.create'), route('admin.donations.show', $this->donation),
            route('admin.financial.index'), route('admin.financial.create'), route('admin.financial.show', $this->record),
            route('admin.financial.edit', $this->record), route('admin.financial.report'), route('admin.financial.report', ['month' => now()->month]),
            route('admin.financial.show', FinancialRecord::where('status', 'approved')->first()),
            route('admin.complaints.index'), route('admin.complaints.show', $this->complaint),
            route('admin.users'),
            route('admin.network.index'), route('admin.network.create', ['type' => 'mitra']),
            route('admin.network.show', $this->mentor), route('admin.network.edit', $this->mentor), route('admin.network.show', $this->partner),
            route('admin.mentoring.index'), route('admin.mentoring.show', $this->mentoringSession),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
