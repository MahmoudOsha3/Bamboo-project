<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminLoginPageTest extends TestCase
{
    public function test_admin_login_page_uses_the_current_site_locale(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->get(route('admin.login'))
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl">', false)
            ->assertSee('مرحباً بعودتك')
            ->assertSee('سيتم تفعيل تسجيل الدخول وصلاحيات الإدارة لاحقاً');
    }

    public function test_admin_login_page_is_available_in_english(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get(route('admin.login'))
            ->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false)
            ->assertSee('Welcome back')
            ->assertSee('login and admin permissions will be enabled later');
    }
}
