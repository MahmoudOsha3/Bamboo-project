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
            ->assertDontSee('معاينة تصميم')
            ->assertSee('data-admin-theme-toggle', false)
            ->assertSee('data-admin-preferences-toggle', false)
            ->assertSee('data-admin-preferences-menu', false)
            ->assertSee(route('admin.shipping'), false)
            ->assertSee(route('admin.payments'), false)
            ->assertSee(route('admin.roles'), false)
            ->assertSee(route('admin.settings'), false)
            ->assertSee(route('admin.admins'), false)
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
            ->assertSee('data-admin-search', false)
            ->assertSee('data-category-create', false)
            ->assertSee('data-category-edit', false)
            ->assertSee('data-category-delete', false)
            ->assertSee('data-page-next', false)
            ->assertSee('<dialog', false);
    }

    public function test_products_page_lists_preview_catalog_and_crud_dialogs(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->get(route('admin.products'))
            ->assertOk()
            ->assertSee('المنتجات')
            ->assertSee('5 منتجات')
            ->assertSee('data-product-create', false)
            ->assertSee('data-product-edit', false)
            ->assertSee('data-product-delete', false)
            ->assertSee('data-page-next', false)
            ->assertSee('name="name_ar"', false)
            ->assertSee('name="name_en"', false)
            ->assertSee('data-name-ar=', false)
            ->assertSee('data-name-en=', false)
            ->assertSee('ملعقة خيزران بقاعدة شفط', false)
            ->assertSee('Bamboo Suction Spoon', false)
            ->assertSee('تأكيد حذف المنتج', false);
    }

    public function test_orders_page_shows_sample_orders_and_a_details_dialog(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->get(route('admin.orders'))
            ->assertOk()
            ->assertSee('ORD-1048')
            ->assertSee('عميل تجريبي 01')
            ->assertSee('بانتظار التجهيز')
            ->assertSee('data-order-details', false)
            ->assertSee('data-admin-list', false)
            ->assertSee('data-page-next', false)
            ->assertSee('data-order-modal', false)
            ->assertSee('لا تمثل عملية شراء فعلية');
    }

    public function test_shipping_page_lists_egyptian_governorates_and_preview_actions(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->get(route('admin.shipping'))
            ->assertOk()
            ->assertSee('إعدادات الشحن')
            ->assertSee('27 محافظة')
            ->assertSee('القاهرة')
            ->assertSee('Cairo')
            ->assertSee('50.00 ج.م')
            ->assertSee('data-shipping-create', false)
            ->assertSee('data-shipping-edit', false)
            ->assertSee('data-shipping-delete', false)
            ->assertSee('name="name_ar"', false)
            ->assertSee('name="name_en"', false)
            ->assertSee('name="fee"', false)
            ->assertSee('data-page-next', false)
            ->assertSee('ولا يغيّر بيانات فعلية');
    }

    public function test_payments_page_lists_sample_methods_and_transaction_details_modal(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->get(route('admin.payments'))
            ->assertOk()
            ->assertSee('المدفوعات')
            ->assertSee('DEMO-PAY-8048')
            ->assertSee('ORD-1048')
            ->assertSee('الدفع نقداً عند الاستلام')
            ->assertSee('بطاقة بنكية')
            ->assertSee('محفظة إلكترونية')
            ->assertSee('data-payment-details', false)
            ->assertSee('data-payment-modal', false)
            ->assertSee('data-page-next', false)
            ->assertSee('لا توجد عمليات أو معاملات مالية حقيقية');
    }

    public function test_roles_page_shows_permission_matrix_and_protected_system_role(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->get(route('admin.roles'))
            ->assertOk()
            ->assertSee('الأدوار والصلاحيات')
            ->assertSee('مالك المتجر')
            ->assertSee('محرر المنتجات')
            ->assertSee('خدمة العملاء')
            ->assertSee('data-role-create', false)
            ->assertSee('data-role-edit', false)
            ->assertSee('data-role-delete', false)
            ->assertSee('data-role-permission', false)
            ->assertSee('تحديد كل الصلاحيات')
            ->assertSee('تغييرات الأدوار مؤقتة، والحسابات والصلاحيات غير مفعلة فعلياً.');
    }

    public function test_site_settings_page_has_bilingual_branding_and_cover_previews(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('إعدادات الموقع')
            ->assertSee('name="brand_ar"', false)
            ->assertSee('name="brand_en"', false)
            ->assertSee('name="hero_title_ar"', false)
            ->assertSee('name="hero_title_en"', false)
            ->assertSee('data-site-logo', false)
            ->assertSee('data-site-cover', false)
            ->assertSee('data-site-preview', false)
            ->assertSee('data-preview-locale="en"', false)
            ->assertSee('لن تُحفظ التغييرات أو الملفات المختارة بعد تحديث الصفحة.');
    }

    public function test_admins_page_lists_sample_accounts_with_preview_only_crud(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->get(route('admin.admins'))
            ->assertOk()
            ->assertSee('المشرفون')
            ->assertSee('mahmoud@example.test')
            ->assertSee('nour@example.test')
            ->assertSee('مالك المتجر')
            ->assertSee('محرر المنتجات')
            ->assertSee('حساب المالك')
            ->assertSee('data-admin-create', false)
            ->assertSee('data-admin-edit', false)
            ->assertSee('data-admin-delete', false)
            ->assertSee('data-admin-search', false)
            ->assertSee('data-page-next', false)
            ->assertSee('name="name_ar"', false)
            ->assertSee('name="name_en"', false)
            ->assertSee('name="email"', false)
            ->assertDontSee('<option value="owner"', false)
            ->assertSee('لن يتم إنشاء حساب أو إرسال دعوة');
    }

    public function test_admin_pages_are_available_in_english(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get(route('admin.categories'))
            ->assertOk()
            ->assertSee('Categories')
            ->assertSee('Bamboo fashion')
            ->assertSee('Home decor');

        $this->withSession(['locale' => 'en'])
            ->get(route('admin.orders'))
            ->assertOk()
            ->assertSee('Orders')
            ->assertSee('ORD-1048')
            ->assertSee('Illustrative orders, not real purchases');

        $this->withSession(['locale' => 'en'])
            ->get(route('admin.shipping'))
            ->assertOk()
            ->assertSee('Shipping settings')
            ->assertSee('27 governorates')
            ->assertSee('Cairo')
            ->assertSee('50.00 EGP');

        $this->withSession(['locale' => 'en'])
            ->get(route('admin.payments'))
            ->assertOk()
            ->assertSee('Payments')
            ->assertSee('DEMO-PAY-8048')
            ->assertSee('Cash collected on delivery')
            ->assertSee('Bank card')
            ->assertSee('Mobile wallet')
            ->assertSee('no real financial transactions');

        $this->withSession(['locale' => 'en'])
            ->get(route('admin.roles'))
            ->assertOk()
            ->assertSee('Roles & permissions')
            ->assertSee('Store owner')
            ->assertSee('Catalog editor')
            ->assertSee('Select all permissions')
            ->assertSee('Role changes are temporary; accounts and permissions are not active.');

        $this->withSession(['locale' => 'en'])
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('Site settings')
            ->assertSee('Site name in Arabic')
            ->assertSee('Cover image')
            ->assertSee('Live preview')
            ->assertSee('Changes and selected files will be lost after reloading.');

        $this->withSession(['locale' => 'en'])
            ->get(route('admin.admins'))
            ->assertOk()
            ->assertSee('Admins')
            ->assertSee('mahmoud@example.test')
            ->assertSee('Store owner')
            ->assertSee('Catalog editor')
            ->assertSee('Owner account')
            ->assertSee('no account is created and no invitation is sent');
    }
}
