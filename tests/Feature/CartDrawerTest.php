<?php

namespace Tests\Feature;

use Tests\TestCase;

class CartDrawerTest extends TestCase
{
    public function test_cart_sidebar_is_available_and_shows_empty_state(): void
    {
        $this->get(route('shop.index'))
            ->assertOk()
            ->assertSee('id="cartDrawer"', false)
            ->assertSee(__('site.cart_empty'));
    }

    public function test_adding_a_product_returns_updated_cart_sidebar_contents(): void
    {
        $response = $this->postJson(route('cart.add'), ['product_id' => 1])
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('subtotal', '26.39');

        $this->assertStringContainsString(__('site.products.spoon'), $response->json('cartHtml'));

        $this->get(route('shop.index'))
            ->assertOk()
            ->assertSee(__('site.products.spoon'))
            ->assertSee('26.39$', false);
    }

    public function test_cart_item_quantity_can_be_increased_decreased_and_removed(): void
    {
        $this->postJson(route('cart.add'), ['product_id' => 1])->assertOk();

        $this->postJson(route('cart.update'), ['product_id' => 1, 'action' => 'increase'])
            ->assertOk()
            ->assertJsonPath('count', 2)
            ->assertJsonPath('subtotal', '52.78');

        $this->postJson(route('cart.update'), ['product_id' => 1, 'action' => 'decrease'])
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('subtotal', '26.39');

        $this->postJson(route('cart.update'), ['product_id' => 1, 'action' => 'remove'])
            ->assertOk()
            ->assertJsonPath('count', 0)
            ->assertJsonPath('subtotal', '0.00')
            ->assertJsonFragment(['cartHtml' => view('partials.cart-items', ['items' => []])->render()]);
    }
}
