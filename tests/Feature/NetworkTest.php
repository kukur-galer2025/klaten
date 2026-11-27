<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\MentoringSession;
use App\Models\NetworkContribution;
use App\Models\NetworkProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NetworkTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_application_is_pending_until_verified(): void
    {
        $this->post(route('network.apply'), [
            'type' => 'mitra',
            'name' => 'PT Batik Sejahtera',
            'contact_person' => 'Ibu Ratna',
            'partner_category' => 'csr',
            'email' => 'csr@batik.test',
            'phone' => '0215550000',
            'contribution_offer' => 'Sponsor 2 kamar setiap tahun',
            'is_public' => '1',
            'data_consent' => '1',
        ])->assertRedirect(route('network'));

        $profile = NetworkProfile::sole();
        $this->assertSame('pending', $profile->status);
        $this->get(route('network'))->assertDontSee('PT Batik Sejahtera');

        $this->actingAs($this->userWithRole('staff_keuangan'))->patch(route('admin.network.verify', $profile));

        $this->assertSame('active', $profile->fresh()->status);
        $this->get(route('network'))->assertSee('PT Batik Sejahtera');
    }

    public function test_application_validates_type_specific_fields_and_duplicates(): void
    {
        $this->post(route('network.apply'), [
            'type' => 'mentor',
            'name' => 'Andi',
            'email' => 'andi@example.com',
            'phone' => '0812',
            'contribution_offer' => 'Mentoring',
            'data_consent' => '1',
        ])->assertSessionHasErrors('expertise');

        NetworkProfile::factory()->active()->create(['email' => 'andi@example.com']);

        $this->post(route('network.apply'), [
            'type' => 'mentor',
            'name' => 'Andi',
            'email' => 'andi@example.com',
            'phone' => '0812',
            'expertise' => 'Ekspor',
            'contribution_offer' => 'Mentoring',
            'data_consent' => '1',
        ])->assertSessionHas('error');

        $this->assertSame(1, NetworkProfile::count());
    }

    public function test_private_profiles_are_not_showcased(): void
    {
        NetworkProfile::factory()->active()->create(['name' => 'Mentor Rahasia', 'is_public' => false]);

        $this->get(route('network'))->assertOk()->assertDontSee('Mentor Rahasia');
    }

    public function test_verified_member_requests_mentoring_and_completion_logs_contribution(): void
    {
        $member = $this->activeMember();
        $mentor = NetworkProfile::factory()->active()->create();
        $staff = $this->userWithRole('staff_bootcamp');

        $this->actingAs($member)->post(route('member.mentoring.store'), [
            'network_profile_id' => $mentor->id,
            'topic' => 'Menentukan harga jual',
            'description' => 'Usaha saya baru berjalan tiga bulan dan margin masih tipis.',
            'format' => 'online',
        ])->assertRedirect(route('member.network.index'));

        $session = MentoringSession::sole();
        $this->assertSame('requested', $session->status);

        $this->actingAs($staff)->patch(route('admin.mentoring.complete', $session), ['duration_hours' => 1])
            ->assertSessionHas('error');

        $this->actingAs($staff)->patch(route('admin.mentoring.schedule', $session), [
            'scheduled_at' => now()->addDays(2)->format('Y-m-d H:i'),
            'location' => 'https://meet.example.com/abc',
        ]);
        $this->assertSame('scheduled', $session->fresh()->status);

        $this->actingAs($staff)->patch(route('admin.mentoring.complete', $session), ['duration_hours' => 1.5]);

        $contribution = NetworkContribution::sole();
        $this->assertSame('completed', $session->fresh()->status);
        $this->assertTrue($contribution->profile->is($mentor));
        $this->assertEquals(1.5, $contribution->hours);
    }

    public function test_mentoring_is_only_for_verified_members_and_active_mentors(): void
    {
        $inactiveMentor = NetworkProfile::factory()->create(['status' => 'inactive']);
        $member = $this->activeMember();

        $this->actingAs($member)->post(route('member.mentoring.store'), [
            'network_profile_id' => $inactiveMentor->id,
            'topic' => 'Topik',
            'description' => 'Deskripsi kebutuhan yang cukup panjang untuk validasi.',
            'format' => 'online',
        ])->assertSessionHasErrors('network_profile_id');

        $pending = $this->userWithRole('member');
        Member::factory()->for($pending)->create();

        $this->actingAs($pending)->post(route('member.mentoring.store'), [
            'network_profile_id' => NetworkProfile::factory()->active()->create()->id,
            'topic' => 'Topik',
            'description' => 'Deskripsi kebutuhan yang cukup panjang untuk validasi.',
            'format' => 'online',
        ])->assertRedirect(route('member.dashboard'));

        $this->assertSame(0, MentoringSession::count());
    }

    public function test_mentor_contact_is_only_shown_when_shared(): void
    {
        NetworkProfile::factory()->active()->create(['email' => 'terbuka@mentor.test', 'share_contact' => true]);
        NetworkProfile::factory()->active()->create(['email' => 'tertutup@mentor.test', 'share_contact' => false]);

        $this->actingAs($this->activeMember())
            ->get(route('member.network.index'))
            ->assertSee('terbuka@mentor.test')
            ->assertDontSee('tertutup@mentor.test');
    }

    public function test_network_admin_is_limited_to_its_divisions(): void
    {
        $this->actingAs($this->userWithRole('staff_bootcamp'))->get(route('admin.network.index'))->assertOk();
        $this->actingAs($this->userWithRole('staff_keuangan'))->get(route('admin.network.index'))->assertOk();
        $this->actingAs($this->userWithRole('staff_singgah'))->get(route('admin.network.index'))->assertForbidden();
        $this->actingAs($this->userWithRole('staff_keuangan'))->get(route('admin.mentoring.index'))->assertForbidden();
    }

    public function test_staff_can_log_contributions_but_not_delete_mentoring_ones(): void
    {
        $staff = $this->userWithRole('staff_bootcamp');
        $volunteer = NetworkProfile::factory()->volunteer()->active()->create();

        $this->actingAs($staff)->post(route('admin.network.contributions.store', $volunteer), [
            'contributed_on' => today()->toDateString(),
            'activity' => 'Piket akhir pekan',
            'hours' => 6,
            'beneficiaries' => 12,
        ])->assertSessionHas('success');

        $this->assertEquals(6, $volunteer->totalHours());

        $session = MentoringSession::factory()->create(['status' => 'completed']);
        $automatic = NetworkContribution::factory()->create(['mentoring_session_id' => $session->id]);

        $this->actingAs($staff)->delete(route('admin.network.contributions.destroy', $automatic))->assertSessionHas('error');
        $this->assertModelExists($automatic);
    }
}
