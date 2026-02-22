<?php

namespace App\Http\Controllers;

use App\Models\Anime;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnimes = Anime::count();
        $totalUsers = \App\Models\User::count();

        return view('dashboard.index', compact('totalAnimes', 'totalUsers'));
    }
}