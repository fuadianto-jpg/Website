<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OnlineTrainingRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_submit_a_request_without_an_account_and_admin_can_see_it(): void
    {
        Storage::fake('local');
        $this->post(route('online-training-requests.store'), ['name' => 'Test Participant', 'email' => 'test@example.com', 'phone' => '08123456789', 'registration_type' => 'certification', 'training' => 'UT Level II', 'return_page' => 'home', 'cv' => UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf'), 'ijazah' => UploadedFile::fake()->create('ijazah.pdf', 10, 'application/pdf'), 'photo' => UploadedFile::fake()->image('photo.jpg')])->assertRedirect(route('home').'#schedule')->assertSessionHas('online_registration_success');
        $this->assertGuest();
        $this->assertDatabaseHas('online_training_requests', ['name' => 'Test Participant', 'training' => 'UT Level II']);
        $this->assertDatabaseHas('participants', ['name' => 'Test Participant', 'user_id' => null]);
        $entry = DB::table('online_training_requests')->first();
        Storage::disk('local')->assertExists([$entry->cv_path, $entry->ijazah_path, $entry->photo_path]);
        $this->assertSame(0, DB::table('users')->count());
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin Training');
        $this->actingAs($admin)->get(route('admin.participants.index'))->assertOk()->assertSee('Test Participant')->assertSee('UT Level II');
        $this->actingAs($admin)->get(route('admin.online-registrations.show', $entry->id))->assertOk()->assertSee('Test Participant');
        $this->actingAs($admin)->get(route('admin.online-registrations.document', [$entry->id, 'cv']))->assertOk();
    }

    public function test_invalid_request_is_not_saved(): void
    {
        $this->from(route('training'))->post(route('online-training-requests.store'), ['name' => '', 'email' => 'invalid', 'training' => 'unknown', 'return_page' => 'training'])->assertSessionHasErrorsIn('onlineRegistration', ['name', 'email', 'phone', 'training']);
        $this->assertDatabaseCount('online_training_requests', 0);
    }

    public function test_request_list_requires_authorized_admin(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Participant');
        $this->actingAs($user)->get(route('admin.participants.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.online-registrations.document', [1, 'cv']))->assertForbidden();
    }
}
