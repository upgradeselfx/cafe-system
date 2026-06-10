<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredMenus = Menu::with(['category', 'media'])
            ->where('is_available', true)
            ->where('is_featured', true)
            ->take(6)
            ->get();

        $categories = Category::where('is_active', true)
            ->withCount(['menus' => fn($q) => $q->where('is_available', true)])
            ->orderBy('sort_order')
            ->get();

        $recommendedMenus = Menu::with(['category', 'media'])
            ->where('is_available', true)
            ->where('is_recommended', true)
            ->take(4)
            ->get();

        return view('home', compact('featuredMenus', 'categories', 'recommendedMenus'));
    }

    public function contact()
    {
        return view('contact');
    }
}
