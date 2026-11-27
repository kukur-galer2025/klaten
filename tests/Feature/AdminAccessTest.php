<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_middleware_is_registered_and_admin_dashboard_loads(): void
    {
        $this->actingAs($this->userWithRole('super_admin'))
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_members_cannot_enter_the_admin_panel(): void
    {
        $this->actingAs($this->activeMember())
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_staff_only_access_their_own_division(): void
    {
        $staff = $this->userWithRole('staff_singgah');

        $this->actingAs($staff)->get(route('admin.members.index'))->assertOk();
        $this->actingAs($staff)->get(route('admin.bookings.index'))->assertOk();
        $this->actingAs($staff)->get(route('admin.financial.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.virtual-offices.index'))->assertForbidden();
    }

    public function test_pembina_can_oversee_finances_but_not_record_them(): void
    {
        $pembina = $this->userWithRole('pembina');

        $this->actingAs($pembina)->get(route('admin.financial.index'))->assertOk();
        $this->actingAs($pembina)->get(route('admin.financial.report'))->assertOk();
        $this->actingAs($pembina)->get(route('admin.financial.create'))->assertForbidden();
    }

    public function test_static_finance_routes_are_not_shadowed_by_detail_routes(): void
    {
        $finance = $this->userWithRole('staff_keuangan');

        $this->actingAs($finance)->get(route('admin.financial.report'))->assertOk();
        $this->actingAs($finance)->get(route('admin.financial.create'))->assertOk();
        $this->actingAs($finance)->get(route('admin.donations.create'))->assertOk();
        $this->actingAs($finance)->get(route('admin.financial.export'))->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_deactivated_users_cannot_log_in(): void
    {
        $user = User::factory()->create(['is_active' => false]);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_deactivated_users_are_logged_out_on_next_request(): void
    {
        $member = $this->activeMember();
        $member->update(['is_active' => false]);

        $this->actingAs($member)->get(route('member.dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
