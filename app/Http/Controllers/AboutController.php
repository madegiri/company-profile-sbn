<?php

namespace App\Http\Controllers;

use App\Models\CompanyBranch;
use App\Models\CompanyClient;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    //
    public function index()
    {
        return view('public.about', [
            'branches' => CompanyBranch::query()->latest()->get(),
            'clients' => CompanyClient::query()->latest()->get(),
        ]);
    }
}
