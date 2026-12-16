<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParticipantMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_setup_is_repeatable_and_participant_page_opens(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Superadmin');
        $this->actingAs($admin)->get(route('admin.participants.index'))->assertOk()->assertSee('Participant Management')->assertSee('No participants found.');
    }
}
