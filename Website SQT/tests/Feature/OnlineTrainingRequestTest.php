<?php
namespace Tests\Feature;

use App\Mail\AdminNewTrainingRegistrationNotification;
use App\Mail\OnlineTrainingRegistrationConfirmation;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OnlineTrainingRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_submit_a_request_without_an_account_and_admin_can_see_it(): void
    {
        Storage::fake('local');
        Mail::fake();
        $batch = \App\Models\Batch::where('method', 'UT Level II')->where('status', 'active')->firstOrFail();
        \Carbon\Carbon::setTestNow('2026-11-11');
        $this->post(route('online-training-requests.store'), ['applicant_type' => 'individual', 'name' => 'Test Participant', 'phone' => '08123456789', 'email' => 'participant@example.com', 'registration_type' => 'certification', 'batch_id' => $batch->id, 'training' => 'UT Level II', 'return_page' => 'home', 'cv' => UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf'), 'ijazah' => UploadedFile::fake()->create('ijazah.pdf', 10, 'application/pdf'), 'photo' => UploadedFile::fake()->image('photo.jpg')])->assertRedirect(route('home').'#schedule')->assertSessionHas('online_registration_success');
        \Carbon\Carbon::setTestNow();
        Mail::assertSent(OnlineTrainingRegistrationConfirmation::class, function ($mail) {
            return $mail->hasTo('participant@example.com');
        });
        Mail::assertSent(AdminNewTrainingRegistrationNotification::class, function ($mail) {
            return $mail->hasTo('admin@saranaqt.com');
        });
        $this->assertGuest();
        $this->assertDatabaseHas('online_training_requests', ['name' => 'Test Participant', 'email' => 'participant@example.com', 'training' => 'UT Level II']);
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
        $this->from(route('training'))->post(route('online-training-requests.store'), ['name' => '', 'training' => 'unknown', 'return_page' => 'training'])->assertSessionHasErrorsIn('onlineRegistration', ['name', 'phone', 'training']);
        $this->assertDatabaseCount('online_training_requests', 0);
    }

    public function test_company_request_requires_contact_and_stores_delivery_details(): void
    {
        Storage::fake('local');
        Mail::fake();
        \Carbon\Carbon::setTestNow('2026-11-11');
        $batch = \App\Models\Batch::where('method', 'UT Level II')->where('status', 'active')->firstOrFail();
        $data = ['applicant_type' => 'company', 'company' => 'Example Company', 'name' => 'Participant', 'phone' => '08123456789', 'registration_type' => 'certification', 'batch_id' => $batch->id, 'training' => 'UT Level II', 'return_page' => 'home', 'cv' => UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf'), 'ijazah' => UploadedFile::fake()->create('diploma.pdf', 10, 'application/pdf'), 'photo' => UploadedFile::fake()->image('photo.jpg')];
        $this->post(route('online-training-requests.store'), $data)->assertSessionHasErrorsIn('onlineRegistration', ['contact_name', 'contact_phone', 'contact_email']);
        $data['contact_name'] = 'Contact Person'; $data['contact_phone'] = '08123456788'; $data['contact_email'] = 'contact@example.com';
        $this->post(route('online-training-requests.store'), $data)->assertSessionHas('online_registration_success');
        Mail::assertSent(OnlineTrainingRegistrationConfirmation::class, function ($mail) {
            return $mail->hasTo('contact@example.com');
        });
        $this->assertDatabaseHas('online_training_requests', ['applicant_type' => 'company', 'company' => 'Example Company', 'contact_name' => 'Contact Person', 'contact_email' => 'contact@example.com', 'email' => null]);
        \Carbon\Carbon::setTestNow();
    }

    public function test_company_certificate_is_not_accessible_to_participant(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Participant');
        $participant = \App\Models\Participant::create(['user_id' => $user->id, 'name' => 'Participant', 'phone' => '08123456789']);
        $batch = \App\Models\Batch::where('method', 'UT Level II')->where('status', 'active')->firstOrFail();
        DB::table('online_training_requests')->insert(['participant_id' => $participant->id, 'batch_id' => $batch->id, 'registration_type' => 'certification', 'applicant_type' => 'company', 'name' => 'Participant', 'email' => 'person@example.com', 'phone' => '08123456789', 'training' => $batch->method]);
        $registration = \App\Models\Registration::create(['participant_id' => $participant->id, 'batch_id' => $batch->id, 'registration_type' => 'certification', 'passing_status' => 'lulus']);
        $this->actingAs($user)->get(route('participant.download_cert', $registration->id))->assertForbidden();
    }

    public function test_initial_registration_rejects_closed_or_wrong_method_batches(): void
    {
        \Carbon\Carbon::setTestNow('2026-11-11');
        $pending = \App\Models\Batch::where('method', 'UT Level II')->where('status', 'inactive')->firstOrFail();
        $openOtherMethod = \App\Models\Batch::where('method', 'PT & MT Level II')->where('status', 'active')->firstOrFail();
        foreach ([$pending, $openOtherMethod] as $batch) {
            $this->post(route('online-training-requests.store'), ['name' => 'Test', 'email' => 'test@example.com', 'phone' => '08123456789', 'registration_type' => 'certification', 'batch_id' => $batch->id, 'training' => 'UT Level II', 'return_page' => 'home', 'cv' => UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf'), 'ijazah' => UploadedFile::fake()->create('ijazah.pdf', 10, 'application/pdf'), 'photo' => UploadedFile::fake()->image('photo.jpg')])->assertSessionHasErrorsIn('onlineRegistration', ['batch_id']);
        }
        $this->assertDatabaseCount('online_training_requests', 0);
        \Carbon\Carbon::setTestNow();
    }

    public function test_schedule_shows_three_upcoming_batches_and_full_calendar(): void
    {
        \Carbon\Carbon::setTestNow('2026-11-11');
        $this->assertSame(['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11'], \App\Models\Batch::whereYear('start_date', 2027)->orderBy('start_date')->pluck('batch_number')->all());
        $response = $this->get(route('training'))->assertOk();
        $response->assertSee('Open Registration')->assertSee('On Schedule')->assertSee('09 Nov 2027')->assertSee('15 Dec 2027');
        \Carbon\Carbon::setTestNow();
    }

    public function test_schedule_counts_online_requests_and_registered_participants_only_once(): void
    {
        \Carbon\Carbon::setTestNow('2026-11-11');
        $batch = \App\Models\Batch::where('method', 'UT Level II')->where('status', 'active')->firstOrFail();
        $participant = \App\Models\Participant::create(['name' => 'Seat Test', 'phone' => '08123456789']);
        DB::table('online_training_requests')->insert(['participant_id' => $participant->id, 'batch_id' => $batch->id, 'name' => 'Seat Test', 'email' => 'seat@example.com', 'phone' => '08123456789', 'training' => $batch->method]);
        \App\Models\Registration::create(['participant_id' => $participant->id, 'batch_id' => $batch->id, 'status' => 'lunas']);
        $this->assertSame(1, $batch->requestedSeatsCount());
        $this->get(route('home'))->assertOk()->assertDontSee('seats remaining')->assertDontSee('SQT calendar');
        \Carbon\Carbon::setTestNow();
    }

    public function test_request_list_requires_authorized_admin(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Participant');
        $this->actingAs($user)->get(route('admin.participants.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.online-registrations.document', [1, 'cv']))->assertForbidden();
    }

    public function test_schedule_opens_next_batch_14_days_before_start_and_completes_started_batch(): void
    {
        // 14 days before Batch #1 (2027-01-12): Batch #1 and next UT Level II batch (#5) are both active.
        \Carbon\Carbon::setTestNow('2026-12-29 09:00:00');
        $this->get(route('home'))->assertOk();
        $this->assertSame('active', \App\Models\Batch::where('batch_number', '1')->value('status'));
        $this->assertSame('active', \App\Models\Batch::where('batch_number', '5')->value('status'));
        $this->assertSame('inactive', \App\Models\Batch::where('batch_number', '8')->value('status'));

        // On Batch #1 start date (2027-01-12): Batch #1 becomes completed, Batch #5 remains active.
        \Carbon\Carbon::setTestNow('2027-01-12 09:00:00');
        $this->get(route('training'))->assertOk()->assertSee('Completed')->assertSee('Open Registration');
        $this->assertSame('completed', \App\Models\Batch::where('batch_number', '1')->value('status'));
        $this->assertSame('active', \App\Models\Batch::where('batch_number', '5')->value('status'));
        \Carbon\Carbon::setTestNow();
    }

    public function test_google_webhook_receives_year_and_batch_or_month_folder_names(): void
    {
        Storage::fake('local');
        Mail::fake();
        Http::fake();
        config(['services.google_sheets.webhook_url' => 'https://example.test/webhook', 'services.google_sheets.secret' => 'sec']);
        \Carbon\Carbon::setTestNow('2026-11-11');

        $batch = \App\Models\Batch::where('method', 'UT Level II')->where('status', 'active')->firstOrFail();
        $this->post(route('online-training-requests.store'), [
            'applicant_type' => 'individual', 'name' => 'Budi', 'phone' => '08123456789', 'email' => 'budi@example.com',
            'registration_type' => 'certification', 'batch_id' => $batch->id, 'training' => 'UT Level II', 'return_page' => 'home',
            'cv' => UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf'),
            'ijazah' => UploadedFile::fake()->create('ijazah.pdf', 10, 'application/pdf'),
            'photo' => UploadedFile::fake()->image('photo.jpg'),
        ])->assertRedirect(route('home').'#schedule');

        $this->post(route('online-training-requests.store'), [
            'applicant_type' => 'individual', 'name' => 'Sari', 'phone' => '08123456788', 'email' => 'sari@example.com',
            'registration_type' => 'recertification', 'proposed_date' => '2027-03-15', 'training' => 'PT & MT Level II', 'return_page' => 'home',
            'cv' => UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf'),
            'ijazah' => UploadedFile::fake()->create('ijazah.pdf', 10, 'application/pdf'),
            'photo' => UploadedFile::fake()->image('photo.jpg'),
        ])->assertRedirect(route('home').'#schedule');

        Http::assertSent(fn ($req) => $req['name'] === 'Budi' && $req['folder_year'] === '2027' && $req['folder_batch'] === 'Batch #1 - UT Level II');
        Http::assertSent(fn ($req) => $req['name'] === 'Sari' && $req['folder_year'] === '2027' && $req['folder_batch'] === 'March');
        \Carbon\Carbon::setTestNow();
    }
}
