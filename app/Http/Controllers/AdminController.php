<?php

namespace App\Http\Controllers;

use App\Services\HomeService;

class AdminController extends Controller
{
    private const CATEGORY_KEYS = ['bamboo', 'decor', 'dinnerware'];

    private const SHIPPING_GOVERNORATES = [
        ['slug' => 'cairo', 'name_ar' => 'القاهرة', 'name_en' => 'Cairo', 'fee' => 50],
        ['slug' => 'giza', 'name_ar' => 'الجيزة', 'name_en' => 'Giza', 'fee' => 55],
        ['slug' => 'alexandria', 'name_ar' => 'الإسكندرية', 'name_en' => 'Alexandria', 'fee' => 75],
        ['slug' => 'qalyubia', 'name_ar' => 'القليوبية', 'name_en' => 'Qalyubia', 'fee' => 60],
        ['slug' => 'beheira', 'name_ar' => 'البحيرة', 'name_en' => 'Beheira', 'fee' => 85],
        ['slug' => 'kafr-el-sheikh', 'name_ar' => 'كفر الشيخ', 'name_en' => 'Kafr El Sheikh', 'fee' => 90],
        ['slug' => 'gharbia', 'name_ar' => 'الغربية', 'name_en' => 'Gharbia', 'fee' => 80],
        ['slug' => 'monufia', 'name_ar' => 'المنوفية', 'name_en' => 'Monufia', 'fee' => 75],
        ['slug' => 'dakahlia', 'name_ar' => 'الدقهلية', 'name_en' => 'Dakahlia', 'fee' => 85],
        ['slug' => 'damietta', 'name_ar' => 'دمياط', 'name_en' => 'Damietta', 'fee' => 95],
        ['slug' => 'port-said', 'name_ar' => 'بورسعيد', 'name_en' => 'Port Said', 'fee' => 100],
        ['slug' => 'ismailia', 'name_ar' => 'الإسماعيلية', 'name_en' => 'Ismailia', 'fee' => 90],
        ['slug' => 'suez', 'name_ar' => 'السويس', 'name_en' => 'Suez', 'fee' => 95],
        ['slug' => 'north-sinai', 'name_ar' => 'شمال سيناء', 'name_en' => 'North Sinai', 'fee' => 150],
        ['slug' => 'south-sinai', 'name_ar' => 'جنوب سيناء', 'name_en' => 'South Sinai', 'fee' => 170],
        ['slug' => 'red-sea', 'name_ar' => 'البحر الأحمر', 'name_en' => 'Red Sea', 'fee' => 160],
        ['slug' => 'matrouh', 'name_ar' => 'مطروح', 'name_en' => 'Matrouh', 'fee' => 155],
        ['slug' => 'faiyum', 'name_ar' => 'الفيوم', 'name_en' => 'Faiyum', 'fee' => 90],
        ['slug' => 'beni-suef', 'name_ar' => 'بني سويف', 'name_en' => 'Beni Suef', 'fee' => 95],
        ['slug' => 'minya', 'name_ar' => 'المنيا', 'name_en' => 'Minya', 'fee' => 110],
        ['slug' => 'assiut', 'name_ar' => 'أسيوط', 'name_en' => 'Assiut', 'fee' => 120],
        ['slug' => 'sohag', 'name_ar' => 'سوهاج', 'name_en' => 'Sohag', 'fee' => 130],
        ['slug' => 'qena', 'name_ar' => 'قنا', 'name_en' => 'Qena', 'fee' => 140],
        ['slug' => 'luxor', 'name_ar' => 'الأقصر', 'name_en' => 'Luxor', 'fee' => 150],
        ['slug' => 'aswan', 'name_ar' => 'أسوان', 'name_en' => 'Aswan', 'fee' => 160],
        ['slug' => 'new-valley', 'name_ar' => 'الوادي الجديد', 'name_en' => 'New Valley', 'fee' => 180],
        ['slug' => 'sharqia', 'name_ar' => 'الشرقية', 'name_en' => 'Sharqia', 'fee' => 85],
    ];

    public function dashboard(HomeService $home)
    {
        return view('admin.dashboard', [
            'productCount' => count($home->getProducts()),
            'categoryCount' => count(self::CATEGORY_KEYS),
            'orderCount' => count($this->previewOrders($home)),
        ]);
    }

    public function categories(HomeService $home)
    {
        $productCounts = collect($home->getProducts())->countBy('category');

        $categories = collect(self::CATEGORY_KEYS)
            ->map(fn (string $key) => [
                'name' => __("site.shop_categories.$key"),
                'slug' => $key,
                'products' => $productCounts->get($key, 0),
            ])
            ->all();

        return view('admin.categories', compact('categories'));
    }

    public function products(HomeService $home)
    {
        $categoryOptions = collect(self::CATEGORY_KEYS)
            ->map(fn (string $key) => [
                'slug' => $key,
                'name' => __("site.shop_categories.$key"),
            ])
            ->all();

        return view('admin.products', [
            'products' => $home->getProducts(),
            'categoryOptions' => $categoryOptions,
        ]);
    }

    public function orders(HomeService $home)
    {
        $orders = $this->previewOrders($home);
        $completedTotal = collect($orders)
            ->where('status', 'completed')
            ->sum('total');

        return view('admin.orders', [
            'orders' => $orders,
            'pendingCount' => collect($orders)->where('status', 'pending')->count(),
            'completedCount' => collect($orders)->where('status', 'completed')->count(),
            'completedTotal' => $completedTotal,
        ]);
    }

    public function shipping()
    {
        return view('admin.shipping', [
            'governorates' => self::SHIPPING_GOVERNORATES,
        ]);
    }

    public function payments(HomeService $home)
    {
        $orders = collect($this->previewOrders($home))->keyBy('number');
        $paymentDetails = [
            ['reference' => 'DEMO-PAY-8048', 'order' => 'ORD-1048', 'method' => 'cod', 'status' => 'pending', 'method_detail' => ''],
            ['reference' => 'DEMO-PAY-8047', 'order' => 'ORD-1047', 'method' => 'card', 'status' => 'paid', 'method_detail' => '•••• 4242'],
            ['reference' => 'DEMO-PAY-8046', 'order' => 'ORD-1046', 'method' => 'wallet', 'status' => 'paid', 'method_detail' => ''],
            ['reference' => 'DEMO-PAY-8045', 'order' => 'ORD-1045', 'method' => 'bank_transfer', 'status' => 'pending', 'method_detail' => ''],
            ['reference' => 'DEMO-PAY-8044', 'order' => 'ORD-1044', 'method' => 'card', 'status' => 'failed', 'method_detail' => '•••• 1881'],
        ];

        $payments = collect($paymentDetails)->map(function (array $payment) use ($orders): array {
            $order = $orders->get($payment['order']);

            return array_merge($order, $payment, [
                'amount' => $order['total'],
            ]);
        })->all();

        return view('admin.payments', [
            'payments' => $payments,
            'paidCount' => collect($payments)->where('status', 'paid')->count(),
            'pendingCount' => collect($payments)->where('status', 'pending')->count(),
            'paidTotal' => collect($payments)->where('status', 'paid')->sum('amount'),
        ]);
    }

    public function roles()
    {
        $permissionGroups = [
            ['key' => 'dashboard', 'permissions' => ['dashboard.view']],
            ['key' => 'categories', 'permissions' => ['categories.view', 'categories.create', 'categories.update', 'categories.delete']],
            ['key' => 'products', 'permissions' => ['products.view', 'products.create', 'products.update', 'products.delete']],
            ['key' => 'orders', 'permissions' => ['orders.view', 'orders.create', 'orders.update', 'orders.delete']],
            ['key' => 'shipping', 'permissions' => ['shipping.view', 'shipping.create', 'shipping.update', 'shipping.delete']],
            ['key' => 'payments', 'permissions' => ['payments.view']],
            ['key' => 'roles', 'permissions' => ['roles.view', 'roles.create', 'roles.update', 'roles.delete']],
        ];
        $allPermissions = collect($permissionGroups)->pluck('permissions')->flatten()->all();
        $roles = [
            [
                'id' => 'owner',
                'name_ar' => 'مالك المتجر',
                'name_en' => 'Store owner',
                'description_ar' => 'صلاحية كاملة لإدارة المتجر ولوحة التحكم.',
                'description_en' => 'Full access to the store and admin workspace.',
                'member_count' => 1,
                'permissions' => $allPermissions,
                'system' => true,
            ],
            [
                'id' => 'manager',
                'name_ar' => 'مدير المتجر',
                'name_en' => 'Store manager',
                'description_ar' => 'إدارة العمليات اليومية ومتابعة الطلبات.',
                'description_en' => 'Manage daily operations and review orders.',
                'member_count' => 2,
                'permissions' => ['dashboard.view', 'categories.view', 'products.view', 'products.create', 'products.update', 'orders.view', 'orders.update', 'shipping.view', 'payments.view', 'roles.view'],
                'system' => false,
            ],
            [
                'id' => 'catalog-editor',
                'name_ar' => 'محرر المنتجات',
                'name_en' => 'Catalog editor',
                'description_ar' => 'إدارة المنتجات والتصنيفات فقط.',
                'description_en' => 'Manage products and categories only.',
                'member_count' => 2,
                'permissions' => ['dashboard.view', 'categories.view', 'categories.create', 'categories.update', 'categories.delete', 'products.view', 'products.create', 'products.update', 'products.delete'],
                'system' => false,
            ],
            [
                'id' => 'order-support',
                'name_ar' => 'خدمة العملاء',
                'name_en' => 'Order support',
                'description_ar' => 'عرض الطلبات وتحديث حالتها ومراجعة الدفع.',
                'description_en' => 'Review orders, update their status, and view payments.',
                'member_count' => 3,
                'permissions' => ['dashboard.view', 'orders.view', 'orders.update', 'payments.view', 'shipping.view'],
                'system' => false,
            ],
        ];

        return view('admin.roles', [
            'roles' => $roles,
            'permissionGroups' => $permissionGroups,
            'memberCount' => collect($roles)->sum('member_count'),
            'permissionCount' => count($allPermissions),
        ]);
    }

    public function settings()
    {
        return view('admin.settings', [
            'settings' => [
                'brand_ar' => __('site.brand', [], 'ar'),
                'brand_en' => __('site.brand', [], 'en'),
                'hero_label_ar' => __('site.hero_label', [], 'ar'),
                'hero_label_en' => __('site.hero_label', [], 'en'),
                'hero_title_ar' => __('site.hero_title', [], 'ar'),
                'hero_title_en' => __('site.hero_title', [], 'en'),
                'hero_sub_ar' => __('site.hero_sub', [], 'ar'),
                'hero_sub_en' => __('site.hero_sub', [], 'en'),
                'cover_url' => asset('assets/img/hero.jpg'),
            ],
        ]);
    }

    public function admins()
    {
        $roleKeys = ['owner', 'manager', 'catalog-editor', 'order-support'];
        $admins = [
            ['id' => 'admin-owner', 'name_ar' => 'محمود عثمان', 'name_en' => 'Mahmoud Othman', 'email' => 'mahmoud@example.test', 'role' => 'owner', 'status' => 'active', 'last_login' => '2026-12-07', 'protected' => true],
            ['id' => 'admin-2', 'name_ar' => 'نور إبراهيم', 'name_en' => 'Nour Ibrahim', 'email' => 'nour@example.test', 'role' => 'manager', 'status' => 'active', 'last_login' => '2026-12-06', 'protected' => false],
            ['id' => 'admin-3', 'name_ar' => 'أحمد خالد', 'name_en' => 'Ahmed Khaled', 'email' => 'ahmed@example.test', 'role' => 'manager', 'status' => 'active', 'last_login' => '2026-12-05', 'protected' => false],
            ['id' => 'admin-4', 'name_ar' => 'سارة محمود', 'name_en' => 'Sara Mahmoud', 'email' => 'sara@example.test', 'role' => 'catalog-editor', 'status' => 'active', 'last_login' => '2026-12-04', 'protected' => false],
            ['id' => 'admin-5', 'name_ar' => 'عمر حسن', 'name_en' => 'Omar Hassan', 'email' => 'omar@example.test', 'role' => 'order-support', 'status' => 'inactive', 'last_login' => null, 'protected' => false],
        ];
        $roles = collect($roleKeys)->mapWithKeys(fn (string $key) => [
            $key => __("site.admin_role_names.$key"),
        ])->all();

        return view('admin.admins', [
            'admins' => $admins,
            'roles' => $roles,
            'activeCount' => collect($admins)->where('status', 'active')->count(),
            'roleCount' => count($roles),
        ]);
    }

    private function previewOrders(HomeService $home): array
    {
        $products = collect($home->getProducts())->keyBy('id');
        $samples = [
            ['number' => 'ORD-1048', 'customer_number' => 1, 'email' => 'customer1@example.test', 'date' => '2026-12-06', 'status' => 'pending', 'items' => [[1, 1], [5, 1]]],
            ['number' => 'ORD-1047', 'customer_number' => 2, 'email' => 'customer2@example.test', 'date' => '2026-12-05', 'status' => 'processing', 'items' => [[2, 1]]],
            ['number' => 'ORD-1046', 'customer_number' => 3, 'email' => 'customer3@example.test', 'date' => '2026-12-03', 'status' => 'completed', 'items' => [[3, 1], [4, 1]]],
            ['number' => 'ORD-1045', 'customer_number' => 4, 'email' => 'customer4@example.test', 'date' => '2026-11-30', 'status' => 'completed', 'items' => [[5, 2]]],
            ['number' => 'ORD-1044', 'customer_number' => 5, 'email' => 'customer5@example.test', 'date' => '2026-11-28', 'status' => 'cancelled', 'items' => [[1, 1]]],
        ];

        return collect($samples)->map(function (array $sample) use ($products): array {
            $items = collect($sample['items'])->map(function (array $item) use ($products): array {
                $product = $products->get($item[0]);

                return [
                    'name' => $product['name'],
                    'image' => $product['img'],
                    'quantity' => $item[1],
                    'unit_price' => $product['price'],
                    'line_total' => round($product['price'] * $item[1], 2),
                ];
            })->all();

            return [
                'number' => $sample['number'],
                'customer' => __('site.admin_sample_customer').' '.str_pad((string) $sample['customer_number'], 2, '0', STR_PAD_LEFT),
                'email' => $sample['email'],
                'date' => $sample['date'],
                'status' => $sample['status'],
                'items' => $items,
                'item_count' => array_sum(array_column($items, 'quantity')),
                'total' => round(array_sum(array_column($items, 'line_total')), 2),
            ];
        })->all();
    }
}
