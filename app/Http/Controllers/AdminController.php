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
}
