<?php

namespace App\Http\Controllers;

use App\Services\HomeService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private HomeService $service) {}

    public function add(Request $request)
    {
        $data  = $request->validate(['product_id' => ['required', 'integer', 'min:1']]);
        $count = $this->service->addToCart((int) $data['product_id']);

        return response()->json(['ok' => true, 'count' => $count, 'message' => __('site.added_to_cart')]);
    }
}
