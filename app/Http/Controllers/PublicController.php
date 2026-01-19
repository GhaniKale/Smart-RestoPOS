<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function menu(Request $request)
    {
        $categoryId = $request->query('category');
        $search = $request->query('q');

        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $products = Product::where('is_active', true)
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy('name')
            ->get();

        return view('public.menu', compact('categories', 'products', 'categoryId', 'search'));
    }

    public function checkout()
    {
        return view('public.checkout');
    }
}
