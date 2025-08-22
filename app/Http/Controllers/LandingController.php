<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyInfo;
use App\Models\Slider;
use App\Models\Product;

class LandingController extends Controller
{
    public function index()
    {
        $company  = CompanyInfo::first();
        $sliders  = Slider::all();
        $products = Product::latest()->get();

        return view('landing', compact('company','sliders','products'));
    }
}
