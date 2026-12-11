<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Menu;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function customer(): User
    {
        return User::where('username', 'customer')->first();
    }

    private function checkout(User $user, Menu $menu, int $quantity, array $extra = [])
    {
        $cart = Cart::create([
            'users_id' => $user->id,
            'menus_id' => $menu->id,
            'menus_price' => $menu->price,
            'quantity' => $quantity,
        ]);

        return $this->actingAs($user)->post('/cart/checkout', array_merge([
            'order_type' => 'dinein',
            'payment_type' => 'qris',
            'items' => [
                $cart->id => ['menu_id' => $menu->id, 'portion' => '1', 'quantity' => $quantity],
            ],
        ], $extra));
    }

    public function test_total_comes_from_menu_price_not_the_form(): void
    {
        $user = $this->customer();
        $menu = Menu::first();
        $before = Transaction::pluck('invoice_number');

        $this->checkout($user, $menu, 2, ['total' => 1])
            ->assertRedirect(route('cart.index'));

        $transaction = Transaction::whereNotIn('invoice_number', $before)->first();
        $this->assertEquals($menu->price * 2, $transaction->total);
    }

    public function test_checkout_lowers_stock_and_empties_cart(): void
    {
        $user = $this->customer();
        $menu = Menu::first();
        $stock = $menu->stock;

        $this->checkout($user, $menu, 3);

        $this->assertEquals($stock - 3, $menu->fresh()->stock);
        $this->assertEquals(0, Cart::where('users_id', $user->id)->count());
    }

    public function test_checkout_fails_when_stock_is_too_low(): void
    {
        $user = $this->customer();
        $menu = Menu::first();
        $menu->update(['stock' => 1]);
        $before = Transaction::count();

        $this->checkout($user, $menu, 5)->assertSessionHas('error');

        $this->assertEquals($before, Transaction::count());
        $this->assertEquals(1, $menu->fresh()->stock);
    }
}
