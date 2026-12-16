<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class WebsiteContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_selection_requires_login_and_admin_role(): void
    {
        $this->get(route('website-content.edit', 'calibration'))->assertRedirect(route('login'));
        Role::create(['name' => 'Participant']);
        $user = User::factory()->create();
        $user->assignRole('Participant');
        $this->actingAs($user)->get(route('website-content.edit', 'calibration'))->assertForbidden();
        $this->actingAs($user)->get(route('website-content.edit', 'equipment'))->assertForbidden();
        $this->actingAs($user)->put(route('website-content.update', 'consumables'), [])->assertForbidden();
    }

    public function test_admin_can_change_calibration_content_and_see_it_on_public_page(): void
    {
        Storage::fake('local');
        Role::create(['name' => 'Superadmin']);
        $user = User::factory()->create();
        $user->assignRole('Superadmin');
        $this->actingAs($user)->put(route('website-content.update', 'calibration'), ['heading' => 'Calibration heading', 'description' => 'Calibration introduction'])->assertRedirect();
        $this->get(route('calibration'))->assertOk()->assertSee('Calibration heading')->assertSee('Calibration introduction');
    }

    public function test_training_admin_cannot_edit_other_sections(): void
    {
        Role::create(['name' => 'Admin Training']);
        $user = User::factory()->create();
        $user->assignRole('Admin Training');
        $this->actingAs($user)->get(route('website-content.edit', 'training'))->assertOk();
        $this->actingAs($user)->get(route('website-content.edit', 'consumables'))->assertForbidden();
        $this->actingAs($user)->get(route('website-content.edit', 'calibration'))->assertForbidden();
    }

    public function test_consumables_descriptions_are_saved_and_shown(): void
    {
        Storage::fake('local');
        Role::create(['name' => 'Superadmin']);
        $user = User::factory()->create();
        $user->assignRole('Superadmin');
        $catalog = json_decode(file_get_contents(resource_path('data/mr-chemie.json')), true);
        $products = collect($catalog)->mapWithKeys(fn ($product) => [$product['code'] => $product['description']])->all();
        $products['MR 79'] = 'Updated product description';
        $this->actingAs($user)->put(route('website-content.update', 'consumables'), ['heading' => 'Products heading', 'description' => 'Products introduction', 'products' => $products])->assertRedirect();
        $this->get(route('consumables.index'))->assertOk()->assertSee('Products heading')->assertSee('Updated product description');
    }

    public function test_training_hero_image_can_be_uploaded_preserved_and_restored(): void
    {
        Storage::fake('local');
        Role::create(['name' => 'Admin Training']);
        $user = User::factory()->create();
        $user->assignRole('Admin Training');
        $data = ['heading' => 'Training heading', 'description' => 'Training description'];
        $this->actingAs($user)->put(route('website-content.update', 'training'), $data + ['hero_image' => UploadedFile::fake()->image('hero.jpg')])->assertRedirect();
        $saved = json_decode(Storage::disk('local')->get('website-content/training.json'), true);
        Storage::disk('local')->assertExists($saved['hero_image']);
        $this->get(route('training'))->assertOk()->assertSee(route('website-image', 'training'));
        $this->get(route('website-image', 'training'))->assertOk();
        $this->actingAs($user)->put(route('website-content.update', 'training'), $data)->assertRedirect();
        $this->assertSame($saved['hero_image'], json_decode(Storage::disk('local')->get('website-content/training.json'), true)['hero_image']);
        $this->actingAs($user)->put(route('website-content.update', 'training'), $data + ['remove_hero_image' => '1'])->assertRedirect();
        Storage::disk('local')->assertMissing($saved['hero_image']);
        $this->get(route('training'))->assertOk()->assertSee('ndt-training-practical.png');
    }

    public function test_non_images_are_rejected(): void
    {
        Storage::fake('local');
        Role::create(['name' => 'Superadmin']);
        $user = User::factory()->create();
        $user->assignRole('Superadmin');
        $this->actingAs($user)->put(route('website-content.update', 'calibration'), ['heading' => 'Heading', 'description' => 'Description', 'hero_image' => UploadedFile::fake()->create('file.pdf', 10, 'application/pdf')])->assertSessionHasErrors('hero_image');
    }

    public function test_equipment_dashboard_updates_page_and_product_descriptions(): void
    {
        Storage::fake('local');
        Role::create(['name' => 'Superadmin']);
        $admin = User::factory()->create();
        $admin->assignRole('Superadmin');
        $products = [];
        foreach (config('equipment-catalog') as $slug => $category) {
            foreach ($category['products'] as $index => $product) {
                $products[$slug.'-'.$index] = $product['description'];
            }
        }
        $products['ultrasonic-0'] = 'Updated equipment description';
        $this->actingAs($admin)->get(route('website-content.edit', 'equipment'))->assertOk()->assertSee('Equipment dashboard');
        $this->actingAs($admin)->put(route('website-content.update', 'equipment'), ['heading' => 'Equipment heading', 'description' => 'Equipment introduction', 'products' => $products, 'hero_image' => UploadedFile::fake()->image('equipment.jpg')])->assertRedirect();
        $this->get(route('equipment'))->assertOk()->assertSee('Equipment heading')->assertSee('Updated equipment description')->assertSee(route('website-image', 'equipment'));
        $this->get(route('website-image', 'equipment'))->assertOk();
    }
}
