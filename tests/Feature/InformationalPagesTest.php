<?php

namespace Tests\Feature;

use Tests\TestCase;

class InformationalPagesTest extends TestCase
{
    public function test_faq_page_displays_questions_and_answers(): void
    {
        app()->setLocale('ar');

        $this->get(route('pages.faq'))
            ->assertOk()
            ->assertSee(__('site.faq_title'))
            ->assertSee('faq-item', false)
            ->assertSee('إتمام الطلب والدفع الإلكتروني غير متاحين بعد');
    }

    public function test_terms_page_displays_draft_notice_and_terms_sections(): void
    {
        app()->setLocale('ar');

        $this->get(route('pages.terms'))
            ->assertOk()
            ->assertSee(__('site.terms_title'))
            ->assertSee(__('site.terms_notice'))
            ->assertSee('terms-item', false)
            ->assertSee('لا تُنشئ طلب شراء أو التزاماً بإتمامه');
    }

    public function test_faq_and_terms_are_linked_from_the_pages_menu(): void
    {
        $this->get(route('pages.faq'))
            ->assertOk()
            ->assertSee(route('pages.faq'), false)
            ->assertSee(route('pages.terms'), false);
    }

    public function test_informational_pages_have_english_translations(): void
    {
        app()->setLocale('en');

        $this->get(route('pages.faq'))
            ->assertOk()
            ->assertSee('Frequently Asked Questions');

        $this->get(route('pages.terms'))
            ->assertOk()
            ->assertSee('This is an initial display draft');
    }

    public function test_contact_page_uses_whatsapp_and_navigation_hides_about_and_blog(): void
    {
        $this->get(route('pages.contact'))
            ->assertOk()
            ->assertSee(__('site.contact_title'))
            ->assertSee('href="https://wa.me/201201955377"', false)
            ->assertSee(route('pages.faq'), false)
            ->assertDontSee(__('site.nav.about'))
            ->assertDontSee(__('site.nav.blog'));
    }
}
