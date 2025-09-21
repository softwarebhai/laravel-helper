<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PriceController extends Controller
{
    public function index()
    {
        //Example Prices
        $productPrice = 12500000.50;
        $discountPrice = 999.99;

        return view('price-example', compact('productPrice', 'discountPrice'));
    }
}
