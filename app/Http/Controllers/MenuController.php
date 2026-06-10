<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $query = Menu::with(['category', 'media'])
            ->where('is_available', true);

        // Filter kategori
        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) =>
                $q->where('slug', $request->category)
            );
        }

        // Pencarian
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sorting
        $sort = $request->get('sort', 'sort_order');
        match($sort) {
            'price_asc'  => $query->orderBy('base_price', 'asc'),
            'price_desc' => $query->orderBy('base_price', 'desc'),
            'name'       => $query->orderBy('name', 'asc'),
            'popular'    => $query->orderBy('sort_order', 'asc'),
            default      => $query->orderBy('sort_order', 'asc'),
        };

        $menus = $query->paginate(12)->withQueryString();

        $activeCategory = $request->get('category', 'semua');

        return view('menu.index', compact('menus', 'categories', 'activeCategory'));
    }

    public function show(string $slug)
    {
        $menu = Menu::with(['category', 'media', 'variants'])
            ->where('slug', $slug)
            ->where('is_available', true)
            ->firstOrFail();

        $variantGroups = $menu->variants
            ->where('is_available', true)
            ->groupBy('type');

        $relatedMenus = Menu::with(['media'])
            ->where('category_id', $menu->category_id)
            ->where('id', '!=', $menu->id)
            ->where('is_available', true)
            ->take(4)
            ->get();

        return view('menu.show', compact('menu', 'variantGroups', 'relatedMenus'));
    }
}
