<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\FinancialRecord;
use App\Models\Member;
use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_members_cannot_book(): void
    {
        $user = $this->userWithRole('member');
        Member::factory()->for($user)->create(['status' => 'pending']);

        $this->actingAs($user)
            ->get(route('member.bookings.create'))
            ->assertRedirect(route('member.dashboard'));
    }

    public function test_verified_member_books_with_server_side_price(): void
    {
        $member = $this->activeMember();
        $room = Room::factory()->create(['price_per_night' => 120000]);

        $this->actingAs($member)->post(route('member.bookings.store'), [
            'room_id' => $room->id,
            'check_in' => today()->addDay()->toDateString(),
            'check_out' => today()->addDays(4)->toDateString(),
            'duration_type' => 'night',
            'purpose' => 'kesehatan',
        ])->assertRedirect();

        $booking = Booking::sole();
        $this->assertSame(3, $booking->duration_days);
        $this->assertEquals(360000, $booking->total_price);
        $this->assertSame('pending', $booking->status);
        $this->assertSame('unpaid', $booking->payment_status);
    }

    public function test_approval_is_blocked_when_the_room_is_full_for_those_dates(): void
    {
        $staff = $this->userWithRole('staff_singgah');
        $room = Room::factory()->create(['capacity' => 1]);
        Booking::factory()->approved()->for($room)->create();
        $overlapping = Booking::factory()->for($room)->create();

        $this->actingAs($staff)->patch(route('admin.bookings.approve', $overlapping))
            ->assertSessionHas('error');

        $this->assertSame('pending', $overlapping->fresh()->status);
    }

    public function test_shared_room_accepts_bookings_up_to_its_capacity(): void
    {
        $staff = $this->userWithRole('staff_singgah');
        $room = Room::factory()->shared(2)->create();
        Booking::factory()->approved()->for($room)->create();
        $second = Booking::factory()->for($room)->create();

        $this->actingAs($staff)->patch(route('admin.bookings.approve', $second));

        $this->assertSame('approved', $second->fresh()->status);
        $this->assertSame('available', $room->fresh()->status, 'Approving a future stay must not mark the room as occupied.');
    }

    public function test_check_in_and_check_out_follow_status_order_and_update_occupancy(): void
    {
        $staff = $this->userWithRole('staff_singgah');
        $room = Room::factory()->create(['capacity' => 1]);
        $booking = Booking::factory()->for($room)->create();

        $this->actingAs($staff)->patch(route('admin.bookings.checkin', $booking))->assertSessionHas('error');

        $booking->update(['status' => 'approved']);
        $this->actingAs($staff)->patch(route('admin.bookings.checkin', $booking));
        $this->assertSame('occupied', $room->fresh()->status);

        $this->actingAs($staff)->patch(route('admin.bookings.checkout', $booking));
        $this->assertSame('available', $room->fresh()->status);
        $this->assertSame('checked_out', $booking->fresh()->status);
    }

    public function test_confirmed_payment_is_booked_into_the_social_fund(): void
    {
        Storage::fake('local');
        $member = $this->activeMember();
        $staff = $this->userWithRole('staff_singgah');
        $booking = Booking::factory()->approved()->for($member)->create(['total_price' => 300000]);

        $this->actingAs($member)
            ->post(route('member.bookings.payment', $booking), ['payment_proof' => UploadedFile::fake()->image('bukti.jpg')])
            ->assertSessionHas('success');
        Storage::disk('local')->assertExists($booking->fresh()->payment_proof);

        $this->actingAs($staff)->patch(route('admin.bookings.payment', $booking), ['action' => 'confirm']);

        $record = FinancialRecord::sole();
        $this->assertSame('paid', $booking->fresh()->payment_status);
        $this->assertSame('sosial', $record->fund_category);
        $this->assertSame('approved', $record->status);
        $this->assertEquals(300000, $record->amount);
        $this->assertTrue($record->reference->is($booking));
    }

    public function test_members_cannot_see_other_members_bookings(): void
    {
        $booking = Booking::factory()->create();

        $this->actingAs($this->activeMember())
            ->get(route('member.bookings.show', $booking))
            ->assertForbidden();
    }
}
