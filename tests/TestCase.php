<?php

namespace Tests;

use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Spatie\Permission\Models\Role;

abstract class TestCase extends BaseTestCase
{
    protected function userWithRole(string $role): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole(Role::findOrCreate($role, 'web'));

        return $user;
    }

    protected function activeMember(): User
    {
        $user = $this->userWithRole('member');
        Member::factory()->active()->for($user)->create();

        return $user->fresh();
    }
}
