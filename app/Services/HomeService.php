<?php

namespace App\Services;

class HomeService
{
    /** كل بيانات الصفحة الرئيسية في مكان واحد (استبدلها لاحقاً بـ Eloquent / Repository). */
    public function getHomeData(): array
    {
        return [
            'announcements' => [__('site.announcement_1'), __('site.announcement_2')],
            'brands'        => range(1, 6),
            'features'      => [
                ['icon' => 'feature-1.png', 'title' => __('site.feature_1_title'), 'text' => __('site.feature_1_text')],
                ['icon' => 'feature-2.png', 'title' => __('site.feature_2_title'), 'text' => __('site.feature_2_text')],
                ['icon' => 'feature-3.png', 'title' => __('site.feature_3_title'), 'text' => __('site.feature_3_text')],
            ],
            'bestsellers'   => [
                $this->product(1, 'p-spoon.jpg',  'spoon',  4.5, 26.39),
                $this->product(2, 'p-basket.jpg', 'basket', 4.0, 70.74, 472.32, 85),
                $this->product(3, 'p-tray.jpg',   'tray',   4.0, 757.30),
            ],
            'popular'       => [
                $this->product(4, 'p-lamp.jpg',  'lamp',  5.0, 83.24, 460.33, 82),
                $this->product(1, 'p-spoon.jpg', 'spoon', 4.5, 26.39),
                $this->product(5, 'p-bag.jpg',   'bag',   4.5, 55.25, 73.26, 25),
            ],
            'testimonials'  => [
                ['img' => 't-1.jpg', 'title' => __('site.t1_title'), 'text' => __('site.t1_text'), 'author' => 'Michele R.'],
                ['img' => 't-2.jpg', 'title' => __('site.t2_title'), 'text' => __('site.t2_text'), 'author' => 'Wendy W.'],
            ],
            'process'       => [
                ['img' => 'process-1.jpg', 'title' => __('site.step_1')],
                ['img' => 'process-2.jpg', 'title' => __('site.step_2')],
                ['img' => 'process-3.jpg', 'title' => __('site.step_3')],
                ['img' => 'process-4.jpg', 'title' => __('site.step_4')],
            ],
            'posts'         => [
                ['img' => 'journal-1.jpg', 'cat' => __('site.cat_press'),     'title' => __('site.post_1')],
                ['img' => 'journal-2.jpg', 'cat' => __('site.cat_lifestyle'), 'title' => __('site.post_2')],
                ['img' => 'journal-3.jpg', 'cat' => __('site.cat_tips'),      'title' => __('site.post_3')],
                ['img' => 'journal-4.jpg', 'cat' => __('site.cat_care'),      'title' => __('site.post_4')],
            ],
            'instagram'     => range(1, 6),
            'footer'        => [
                'info'       => ['home', 'about', 'best', 'offers', 'contact'],
                'categories' => ['baby', 'fashion', 'toiletries', 'dinnerware', 'decor'],
            ],
        ];
    }

    public function cartCount(): int
    {
        return (int) collect(session('cart', []))->sum();
    }

    public function addToCart(int $productId): int
    {
        $cart = session('cart', []);
        $cart[$productId] = ($cart[$productId] ?? 0) + 1;
        session(['cart' => $cart]);

        return $this->cartCount();
    }

    private function product(int $id, string $img, string $key, float $rating, float $price, ?float $old = null, ?int $off = null): array
    {
        return [
            'id' => $id, 'img' => $img, 'name' => __("site.products.$key"),
            'rating' => $rating, 'price' => $price, 'old_price' => $old, 'off' => $off,
        ];
    }
}
