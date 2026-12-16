<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardRoleSeparationTest extends TestCase
{
    use RefreshDatabase;

    public function test_website_admin_can_manage_site_but_cannot_access_training_records(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Admin Website');
        $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('website-dashboard'));
        $this->actingAs($user)->get(route('website-dashboard'))->assertOk();
        $this->actingAs($user)->get(route('website-content.edit', 'equipment'))->assertOk();
        $this->actingAs($user)->get(route('team.edit'))->assertOk();
        $this->actingAs($user)->get(route('equipment-catalog.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.participants.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.batches.index'))->assertForbidden();
    }

    public function test_training_admin_can_access_training_but_not_website_settings(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Admin Training');
        $this->actingAs($user)->get(route('admin.batches.index'))->assertOk();
        $this->actingAs($user)->get(route('website-dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('website-content.edit', 'equipment'))->assertForbidden();
    }

    public function test_each_admin_is_sent_to_their_own_dashboard_after_login(): void
    {
        $this->seed(RoleSeeder::class);
        $website = User::factory()->create(['password' => bcrypt('test-password')]);
        $website->assignRole('Admin Website');
        $this->post(route('login'), ['email' => $website->email, 'password' => 'test-password'])->assertRedirect(route('website-dashboard'));
        $this->post(route('logout'));
        $training = User::factory()->create(['password' => bcrypt('test-password')]);
        $training->assignRole('Admin Training');
        $this->post(route('login'), ['email' => $training->email, 'password' => 'test-password'])->assertRedirect(route('dashboard'));
    }
}
