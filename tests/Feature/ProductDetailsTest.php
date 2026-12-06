<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProductDetailsTest extends TestCase
{
    public function test_product_cards_link_to_the_product_details_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('products.show', 1), false);
    }

    public function test_product_details_page_displays_the_selected_product(): void
    {
        $this->get(route('products.show', 1))
            ->assertOk()
            ->assertSee(__('site.products.spoon'))
            ->assertSee(__('site.material'))
            ->assertSee(__('site.add_to_cart'))
            ->assertSee('data-gallery-step="-1"', false)
            ->assertSee('data-gallery-step="1"', false)
            ->assertDontSee('product-gallery-thumb')
            ->assertSee('p-basket.jpg', false)
            ->assertSee('p-tray.jpg', false);
    }

    public function test_product_gallery_can_swap_between_multiple_images(): void
    {
        $response = $this->get(route('products.show', 1))->assertOk();

        $response->assertSee('data-gallery-images=', false)
            ->assertSee('p-spoon.jpg', false)
            ->assertSee('p-basket.jpg', false)
            ->assertSee('p-tray.jpg', false);
    }

    public function test_every_catalog_product_has_a_details_page(): void
    {
        foreach (range(1, 5) as $productId) {
            $this->get(route('products.show', $productId))->assertOk();
        }
    }

    public function test_unknown_product_details_page_returns_not_found(): void
    {
        $this->get('/products/999')->assertNotFound();
    }
}
