<?php

namespace App\Http\Controllers;

use App\Services\HomeService;

class AdminController extends Controller
{
    private const CATEGORY_KEYS = ['bamboo', 'decor', 'dinnerware'];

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
