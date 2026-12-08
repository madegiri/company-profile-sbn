<?php

namespace App\Http\Controllers;

use App\Models\CompanyBranch;
use App\Models\CompanyClient;
use App\Models\News;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index()
    {
        $clients = CompanyClient::query()->latest()->get();

        return view('public.home', [
            'latestNews' => News::query()->latest()->take(3)->get(),
            'branches' => CompanyBranch::query()->latest()->take(3)->get(),
            'clients' => $clients,
            'products' => Product::query()
                ->visible()
                ->with('productCategory.brand')
                ->latest()
                ->take(3)
                ->get(),
            'productCount' => Product::query()->visible()->count(),
            'cabangCount' => CompanyBranch::query()->count(),
            'partnerCount' => $clients->count(),
        ]);
    }
}
