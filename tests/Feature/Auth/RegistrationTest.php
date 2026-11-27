<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_register_with_a_pending_membership(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '081234567890',
            'nik' => '3310010101900002',
            'member_type' => 'warga',
            'password' => 'password',
            'password_confirmation' => 'password',
            'data_consent' => '1',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('member.dashboard', absolute: false));

        $user = User::where('email', 'test@example.com')->first();
        $this->assertTrue($user->hasRole('member'));
        $this->assertSame('pending', $user->member->status);
        $this->assertNotNull($user->member->data_consent_at);
    }

    public function test_registration_requires_data_consent_and_valid_nik(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '081234567890',
            'nik' => '12345',
            'member_type' => 'warga',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors(['nik', 'data_consent']);
        $this->assertGuest();
    }
}
