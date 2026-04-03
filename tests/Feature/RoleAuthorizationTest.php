<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that Super Admin can access roles index and store roles.
     */
    public function test_super_admin_can_manage_roles(): void
    {
        $superAdmin = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
        ]);

        $response = $this->actingAs($superAdmin)->get(route('roles.index'));
        $response->assertStatus(200);

        $response = $this->actingAs($superAdmin)->post(route('roles.store'), [
            'name' => 'New Test Role',
        ]);
        $response->assertRedirect(route('roles.index'));
        $this->assertDatabaseHas('roles', ['name' => 'New Test Role']);
    }

    /**
     * Test that Admin can access roles index and store roles.
     */
    public function test_admin_can_manage_roles(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->actingAs($admin)->get(route('roles.index'));
        $response->assertStatus(200);

        $response = $this->actingAs($admin)->post(route('roles.store'), [
            'name' => 'Admin Test Role',
        ]);
        $response->assertRedirect(route('roles.index'));
        $this->assertDatabaseHas('roles', ['name' => 'Admin Test Role']);
    }

    /**
     * Test that non-admin roles (e.g., HR) cannot manage roles.
     */
    public function test_non_admin_cannot_manage_roles(): void
    {
        $hr = User::factory()->create([
            'role' => User::ROLE_HR,
        ]);

        $response = $this->actingAs($hr)->get(route('roles.index'));
        $response->assertStatus(403);

        $response = $this->actingAs($hr)->post(route('roles.store'), [
            'name' => 'Unauthorized Role',
        ]);
        $response->assertStatus(403);
        $this->assertDatabaseMissing('roles', ['name' => 'Unauthorized Role']);
    }
}
