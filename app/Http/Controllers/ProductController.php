<?php

namespace App\Http\Controllers;

use App\Services\HomeService;

class ProductController extends Controller
{
    public function __construct(private HomeService $home) {}

    public function show(int $product)
    {
        $product = $this->home->findProduct($product);

        abort_if($product === null, 404);

        return view('products.show', [
            'data' => $this->home->getHomeData(),
            'product' => $product,
            'gallery' => $this->home->getProductGallery($product['id']),
            'relatedProducts' => $this->home->getRelatedProducts($product['id']),
            'cartData' => $this->home->getCartData(),
        ]);
    }
}
