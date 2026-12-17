<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StarterKitTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_loads(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk()->assertSee('Merch Kampus');
    }

    public function test_catalog_filters_by_category(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/products?category=Drinkware')
            ->assertOk()
            ->assertSee('Tumbler 500 ml')
            ->assertDontSee('Jaket Almamater');
    }

    public function test_guest_is_redirected_from_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_can_open_dashboard_and_product_list(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@merch.test')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/products')->assertOk()->assertSee('Tote Bag Kanvas');
    }
}
