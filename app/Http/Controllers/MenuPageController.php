<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;

class MenuPageController extends Controller
{
    /**
     * Tampilkan halaman menu lengkap untuk user.
     */
    public function index(Request $request)
    {
        $categories = Category::withCount('menus')->orderBy('name')->get();
        
        $query = Menu::where('is_available', true)->with('category');

        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category_id', $request->category);
        }

        $menus = $query->orderBy('name')->get();

        return view('menu.index', compact('menus', 'categories'));
    }
}
