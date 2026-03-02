<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the application landing page.
     */
    public function index()
    {
        $menus = Menu::where('is_available', true)
                     ->with('category')
                     ->latest()
                     ->take(4)
                     ->get();

        return view('home.index', compact('menus'));
    }
}
