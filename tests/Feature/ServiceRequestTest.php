<?php

namespace Tests\Feature;

use App\Models\Bootcamp;
use App\Models\BootcampRegistration;
use App\Models\CoworkingReservation;
use App\Models\FinancialRecord;
use App\Models\Member;
use App\Models\VirtualOffice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_applies_for_virtual_office_priced_from_config(): void
    {
        $member = $this->activeMember();

        $this->actingAs($member)->post(route('member.virtual-offices.store'), [
            'business_name' => 'Batik Klaten Jaya',
            'plan' => 'standard',
            'duration_months' => 6,
        ])->assertRedirect();

        $virtualOffice = VirtualOffice::sole();
        $this->assertEquals(300000, $virtualOffice->monthly_fee);
        $this->assertEquals(1800000, $virtualOffice->total_price);
        $this->assertSame('pending', $virtualOffice->status);
    }

    public function test_approving_virtual_office_sets_the_active_period_and_payment_goes_to_productive_fund(): void
    {
        $staff = $this->userWithRole('staff_vo_coworking');
        $virtualOffice = VirtualOffice::factory()->create(['duration_months' => 3]);

        $this->actingAs($staff)->patch(route('admin.virtual-offices.approve', $virtualOffice), ['start_date' => '2027-01-01']);
        $virtualOffice->refresh();
        $this->assertSame('active', $virtualOffice->status);
        $this->assertSame('2027-03-31', $virtualOffice->end_date->toDateString());

        $this->actingAs($staff)->patch(route('admin.virtual-offices.payment', $virtualOffice), ['action' => 'confirm']);
        $this->assertSame('produktif', FinancialRecord::sole()->fund_category);
    }

    public function test_coworking_reservation_respects_room_availability(): void
    {
        $member = $this->activeMember();
        $date = today()->addDays(3)->toDateString();
        CoworkingReservation::factory()->create(['space_type' => 'meeting_room', 'reservation_date' => $date, 'status' => 'approved']);

        $this->actingAs($member)->post(route('member.coworking.store'), [
            'space_type' => 'meeting_room',
            'reservation_date' => $date,
            'start_time' => '10:00',
            'end_time' => '12:00',
            'capacity_needed' => 3,
        ])->assertSessionHasErrors('start_time');

        $this->actingAs($member)->post(route('member.coworking.store'), [
            'space_type' => 'meeting_room',
            'reservation_date' => $date,
            'start_time' => '11:00',
            'end_time' => '13:00',
            'capacity_needed' => 3,
        ])->assertSessionHasNoErrors();

        $reservation = CoworkingReservation::latest('id')->first();
        $this->assertEquals(150000, $reservation->total_price);
        $this->assertSame(2, $reservation->duration_hours);
    }

    public function test_bootcamp_registration_snapshots_fee_and_respects_quota(): void
    {
        $bootcamp = Bootcamp::factory()->paid(200000)->create(['max_participants' => 1]);
        $first = $this->activeMember();
        $second = $this->activeMember();

        $this->actingAs($first)->post(route('member.bootcamp.register', $bootcamp), [
            'motivation' => 'Saya ingin mengembangkan usaha keripik tempe keluarga.',
        ])->assertRedirect(route('member.bootcamp.index'));

        $registration = BootcampRegistration::sole();
        $this->assertEquals(200000, $registration->fee_paid);
        $this->assertSame('unpaid', $registration->payment_status);

        $this->actingAs($this->userWithRole('staff_bootcamp'))
            ->patch(route('admin.bootcamp.registration.status', $registration), ['status' => 'approved']);
        $this->assertSame('full', $bootcamp->fresh()->status);

        $this->actingAs($second)->post(route('member.bootcamp.register', $bootcamp), [
            'motivation' => 'Saya juga ingin belajar bisnis digital untuk UMKM.',
        ])->assertSessionHas('error');
    }

    public function test_free_bootcamp_registrations_need_no_payment(): void
    {
        $bootcamp = Bootcamp::factory()->create();

        $this->actingAs($this->activeMember())->post(route('member.bootcamp.register', $bootcamp), [
            'motivation' => 'Ingin belajar dari mentor dan bertemu sesama pelaku usaha.',
        ]);

        $this->assertSame('free', BootcampRegistration::sole()->payment_status);
    }

    public function test_rejected_member_can_resubmit_data_for_verification(): void
    {
        $user = $this->userWithRole('member');
        $member = Member::factory()->for($user)->create(['status' => 'rejected', 'notes' => 'NIK tidak terbaca']);

        $this->actingAs($user)->put(route('member.profile.update'), [
            'full_name' => 'Nama Diperbaiki',
            'nik' => $member->nik,
            'phone' => '081200000000',
            'member_type' => 'profesional',
        ])->assertRedirect(route('member.dashboard'));

        $this->assertSame('pending', $member->fresh()->status);
    }
}
