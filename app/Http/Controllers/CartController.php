<?php

namespace App\Http\Controllers;

use App\Services\HomeService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    public function __construct(private HomeService $service) {}

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', Rule::in(array_column($this->service->getProducts(), 'id'))],
        ]);
        $this->service->addToCart((int) $data['product_id']);

        return response()->json($this->cartResponse(__('site.added_to_cart')));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', Rule::in(array_column($this->service->getProducts(), 'id'))],
            'action' => ['required', Rule::in(['increase', 'decrease', 'remove'])],
        ]);

        $this->service->updateCartItem((int) $data['product_id'], $data['action']);

        return response()->json($this->cartResponse());
    }

    private function cartResponse(?string $message = null): array
    {
        $cart = $this->service->getCartData();

        return [
            'ok' => true,
            'count' => $cart['count'],
            'message' => $message,
            'cartHtml' => view('partials.cart-items', ['items' => $cart['items']])->render(),
            'subtotal' => number_format($cart['subtotal'], 2, '.', ''),
        ];
    }
}
