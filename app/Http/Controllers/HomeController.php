<?php

namespace App\Http\Controllers;

use App\Services\HomeService;

class HomeController extends Controller
{
    public function __construct(private HomeService $home) {}

    public function index()
    {
        return view('home', [
            'data'      => $this->home->getHomeData(),
            'cartCount' => $this->home->cartCount(),
        ]);
    }
}
