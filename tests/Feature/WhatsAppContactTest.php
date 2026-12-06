<?php

namespace Tests\Feature;

use Tests\TestCase;

class WhatsAppContactTest extends TestCase
{
    public function test_whatsapp_float_link_is_available_on_all_site_pages(): void
    {
        $urls = [
            route('home'),
            route('shop.index'),
            route('products.show', 1),
            route('pages.faq'),
            route('pages.terms'),
            route('pages.contact'),
        ];

        foreach ($urls as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('class="whatsapp-float"', false)
                ->assertSee('href="https://wa.me/201201955377"', false)
                ->assertSee(__('site.whatsapp_contact'));
        }
    }
}
