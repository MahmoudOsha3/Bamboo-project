<?php

namespace App\Http\Controllers;

use App\Services\HomeService;

class PagesController extends Controller
{
    public function __construct(private HomeService $home) {}

    public function faq()
    {
        return view('pages.faq', [
            'data' => $this->home->getHomeData(),
            'cartData' => $this->home->getCartData(),
            'faqs' => __('site.faq_items'),
        ]);
    }

    public function terms()
    {
        return view('pages.terms', [
            'data' => $this->home->getHomeData(),
            'cartData' => $this->home->getCartData(),
            'terms' => __('site.terms_sections'),
        ]);
    }

    public function contact()
    {
        return view('pages.contact', [
            'data' => $this->home->getHomeData(),
            'cartData' => $this->home->getCartData(),
        ]);
    }
}
