<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $headerCategories = Category::active()
            ->orderBy('name')
            ->get();

        $query = Product::with(['images', 'vendor', 'category', 'brand'])
            ->active();

        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        if ($request->filled('q')) {
            $query->search($request->q);
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::active()->withCount('products')->orderBy('name')->get();

        $selectedCategory = $request->filled('category')
            ? Category::where('slug', $request->category)->first()
            : null;

        return view('catalog.index', compact('headerCategories', 'products', 'categories', 'selectedCategory'));
    }
}
