<?php

namespace App\Services;

class HomeService
{
    /** كل بيانات الصفحة الرئيسية في مكان واحد (استبدلها لاحقاً بـ Eloquent / Repository). */
    public function getHomeData(): array
    {
        $products = $this->products();

        return [
            'announcements' => [__('site.announcement_1'), __('site.announcement_2')],
            'brands' => range(1, 6),
            'features' => [
                ['icon' => 'feature-1.png', 'title' => __('site.feature_1_title'), 'text' => __('site.feature_1_text')],
                ['icon' => 'feature-2.png', 'title' => __('site.feature_2_title'), 'text' => __('site.feature_2_text')],
                ['icon' => 'feature-3.png', 'title' => __('site.feature_3_title'), 'text' => __('site.feature_3_text')],
            ],
            'bestsellers' => [
                $products[1],
                $products[2],
                $products[3],
            ],
            'popular' => [
                $products[4],
                $products[1],
                $products[5],
            ],
            'testimonials' => [
                ['img' => 't-1.jpg', 'title' => __('site.t1_title'), 'text' => __('site.t1_text'), 'author' => 'Michele R.'],
                ['img' => 't-2.jpg', 'title' => __('site.t2_title'), 'text' => __('site.t2_text'), 'author' => 'Wendy W.'],
            ],
            'process' => [
                ['img' => 'process-1.jpg', 'title' => __('site.step_1')],
                ['img' => 'process-2.jpg', 'title' => __('site.step_2')],
                ['img' => 'process-3.jpg', 'title' => __('site.step_3')],
                ['img' => 'process-4.jpg', 'title' => __('site.step_4')],
            ],
            'posts' => [
                ['img' => 'journal-1.jpg', 'cat' => __('site.cat_press'),     'title' => __('site.post_1')],
                ['img' => 'journal-2.jpg', 'cat' => __('site.cat_lifestyle'), 'title' => __('site.post_2')],
                ['img' => 'journal-3.jpg', 'cat' => __('site.cat_tips'),      'title' => __('site.post_3')],
                ['img' => 'journal-4.jpg', 'cat' => __('site.cat_care'),      'title' => __('site.post_4')],
            ],
            'instagram' => range(1, 6),
            'footer' => [
                'info' => ['home', 'best', 'offers', 'contact'],
                'categories' => ['baby', 'fashion', 'toiletries', 'dinnerware', 'decor'],
            ],
        ];
    }

    public function findProduct(int $id): ?array
    {
        return $this->products()[$id] ?? null;
    }

    public function getProducts(): array
    {
        return array_values($this->products());
    }

    public function getProductGallery(int $id): array
    {
        $products = $this->products();
        $product = $products[$id] ?? null;

        if ($product === null) {
            return [];
        }

        $placeholderImages = array_map(
            fn (array $item) => $item['img'],
            array_slice(array_values(array_filter(
                $products,
                fn (array $item) => $item['id'] !== $id
            )), 0, 2)
        );

        return array_merge([$product['img']], $placeholderImages);
    }

    public function getRelatedProducts(int $id): array
    {
        return array_slice(array_values(array_filter(
            $this->products(),
            fn (array $product) => $product['id'] !== $id
        )), 0, 3);
    }

    public function cartCount(): int
    {
        return (int) collect(session('cart', []))->sum();
    }

    public function getCartData(): array
    {
        $products = $this->products();
        $items = [];
        $subtotal = 0.0;

        foreach (session('cart', []) as $id => $quantity) {
            $product = $products[(int) $id] ?? null;
            $quantity = (int) $quantity;

            if ($product === null || $quantity < 1) {
                continue;
            }

            $lineTotal = $product['price'] * $quantity;
            $items[] = array_merge($product, ['quantity' => $quantity, 'line_total' => $lineTotal]);
            $subtotal += $lineTotal;
        }

        return [
            'items' => $items,
            'count' => $this->cartCount(),
            'subtotal' => $subtotal,
        ];
    }

    public function addToCart(int $productId): int
    {
        $cart = session('cart', []);
        $cart[$productId] = ($cart[$productId] ?? 0) + 1;
        session(['cart' => $cart]);

        return $this->cartCount();
    }

    public function updateCartItem(int $productId, string $action): int
    {
        $cart = session('cart', []);

        if ($action === 'remove') {
            unset($cart[$productId]);
        } elseif ($action === 'decrease') {
            if (($cart[$productId] ?? 0) <= 1) {
                unset($cart[$productId]);
            } else {
                $cart[$productId]--;
            }
        } elseif ($action === 'increase') {
            $cart[$productId] = ($cart[$productId] ?? 0) + 1;
        }

        session(['cart' => $cart]);

        return $this->cartCount();
    }

    private function products(): array
    {
        return [
            1 => $this->product(1, 'p-spoon.jpg', 'spoon', 'dinnerware', 4.5, 26.39),
            2 => $this->product(2, 'p-basket.jpg', 'basket', 'decor', 4.0, 70.74, 472.32, 85),
            3 => $this->product(3, 'p-tray.jpg', 'tray', 'dinnerware', 4.0, 757.30),
            4 => $this->product(4, 'p-lamp.jpg', 'lamp', 'decor', 5.0, 83.24, 460.33, 82),
            5 => $this->product(5, 'p-bag.jpg', 'bag', 'bamboo', 4.5, 55.25, 73.26, 25),
        ];
    }

    private function product(int $id, string $img, string $key, string $category, float $rating, float $price, ?float $old = null, ?int $off = null): array
    {
        return [
            'id' => $id, 'img' => $img, 'name' => __("site.products.$key"),
            'name_ar' => __("site.products.$key", [], 'ar'),
            'name_en' => __("site.products.$key", [], 'en'),
            'rating' => $rating, 'price' => $price, 'old_price' => $old, 'off' => $off,
            'category' => $category, 'category_name' => __("site.shop_categories.$category"),
            'description' => __("site.product_descriptions.$key"),
            'material' => __("site.product_materials.$key"),
            'dimensions' => __("site.product_dimensions.$key"),
            'care' => __("site.product_care.$key"),
        ];
    }
}
