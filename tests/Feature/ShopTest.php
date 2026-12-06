<?php

namespace Tests\Feature;

use Tests\TestCase;

class ShopTest extends TestCase
{
    public function test_shop_page_displays_the_static_product_catalog_and_frontend_filters(): void
    {
        $response = $this->get(route('shop.index'))
            ->assertOk()
            ->assertSee(__('site.shop_title'))
            ->assertSee('data-shop-search', false)
            ->assertSee('data-shop-category', false)
            ->assertSee('data-shop-sort', false)
            ->assertSee('data-shop-price', false)
            ->assertSee('data-shop-sale', false);

        $this->assertSame(5, substr_count($response->getContent(), 'data-product-card'));
    }

    public function test_shop_navigation_links_to_the_product_catalog(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('shop.index'), false);
    }
}
