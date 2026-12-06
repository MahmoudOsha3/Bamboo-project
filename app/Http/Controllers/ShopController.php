<?php

namespace App\Http\Controllers;

use App\Services\HomeService;

class ShopController extends Controller
{
    public function __construct(private HomeService $home) {}

    public function index()
    {
        $products = $this->home->getProducts();

        return view('shop.index', [
            'data' => $this->home->getHomeData(),
            'products' => $products,
            'priceLimit' => (int) ceil(max(array_column($products, 'price'))),
            'cartData' => $this->home->getCartData(),
        ]);
    }
}
