<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    public function test_dashboard_displays_store_preview_metrics_and_links_to_categories(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('لوحة التحكم')
            ->assertSee('5')
            ->assertSee('3')
            ->assertSee(route('admin.categories'), false)
            ->assertSee('معاينة تصميم')
            ->assertSee('data-admin-theme-toggle', false)
            ->assertDontSee('إدارة متجرك تبدأ هنا');
    }

    public function test_categories_page_lists_catalog_categories_and_preview_actions(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->get(route('admin.categories'))
            ->assertOk()
            ->assertSee('أزياء الخيزران')
            ->assertSee('ديكور المنزل')
            ->assertSee('أدوات المائدة')
            ->assertSee('منتج واحد')
            ->assertSee('منتجان')
            ->assertSee('data-category-search', false)
            ->assertSee('data-category-create', false)
            ->assertSee('data-category-edit', false)
            ->assertSee('<dialog', false);
    }

    public function test_admin_pages_are_available_in_english(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get(route('admin.categories'))
            ->assertOk()
            ->assertSee('Categories')
            ->assertSee('Bamboo fashion')
            ->assertSee('Home decor');
    }
}
