<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LocalDashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_explicit_local_selection_opens_the_requested_dashboard(): void
    {
        app()->detectEnvironment(fn () => 'local');
        config(['app.local_dashboard_access' => true]);
        Role::create(['name' => 'Superadmin']);
        $admin = User::factory()->create();
        $admin->assignRole('Superadmin');
        $this->withSession(['_token' => 'test-token'])->post(route('local-dashboard', 'calibration'), ['_token' => 'test-token'])->assertRedirect(route('website-content.edit', 'calibration'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_local_bypass_is_disabled_when_not_explicitly_enabled(): void
    {
        config(['app.local_dashboard_access' => false]);
        $this->post(route('local-dashboard', 'training'))->assertNotFound();
        $this->assertGuest();
    }

    public function test_non_loopback_requests_cannot_use_local_bypass(): void
    {
        app()->detectEnvironment(fn () => 'local');
        config(['app.local_dashboard_access' => true]);
        $this->withSession(['_token' => 'test-token'])->call('POST', route('local-dashboard', 'training'), ['_token' => 'test-token'], server: ['REMOTE_ADDR' => '192.0.2.1'])->assertNotFound();
        $this->assertGuest();
    }

    public function test_missing_superadmin_is_reported_without_an_exception(): void
    {
        app()->detectEnvironment(fn () => 'local');
        config(['app.local_dashboard_access' => true]);
        $this->withSession(['_token' => 'test-token'])->post(route('local-dashboard', 'training'), ['_token' => 'test-token'])->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
