<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function admin(): User
    {
        return User::where('username', 'admin')->first();
    }

    private function customer(): User
    {
        return User::where('username', 'customer')->first();
    }

    public function test_home_page_shows_the_menu(): void
    {
        $this->get('/')->assertOk()->assertSee('Sunstar Fresh Melon Juice');
    }

    public function test_menu_detail_page_loads(): void
    {
        $this->get('/menus/1')->assertOk();
    }

    public function test_guest_is_sent_to_login_from_cart(): void
    {
        $this->get('/cart')->assertRedirect();
        $this->assertGuest();
    }

    public function test_admin_is_sent_to_dashboard_after_login(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_customer_cannot_open_admin_pages(): void
    {
        $this->actingAs($this->customer());

        foreach (['/admin/dashboard', '/admin/food', '/admin/order', '/admin/category'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_admin_can_open_admin_pages(): void
    {
        $this->actingAs($this->admin());

        foreach (['/admin/dashboard', '/admin/food', '/admin/order', '/admin/category'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
