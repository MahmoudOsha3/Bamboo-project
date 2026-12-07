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
