<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $headerCategories = Category::active()
            ->orderBy('name')
            ->get();

        $banners = Banner::active()
            ->ordered()
            ->get();

        /* $tkdnProducts = Product::with(['images', 'vendor', 'category'])
            ->active()
            ->latest()
            ->take(8)
            ->get(); */

        /* $umkkProducts = Product::with(['images', 'vendor', 'category'])
            ->active()
            ->latest()
            ->skip(8)
            ->take(8)
            ->get(); */

        /* $konsolidasiProducts = Product::with(['images', 'vendor', 'category'])
            ->active()
            ->latest()
            ->skip(16)
            ->take(8)
            ->get(); */

        $allProducts = Product::with(['images', 'vendor', 'category'])
            ->active()
            ->latest()
            ->get();

        $vendors = Vendor::withCount('products')
            ->active()
            ->orderByDesc('is_preferred')
            ->orderBy('name')
            ->take(12)
            ->get();

        $hasProducts = $allProducts->isNotEmpty();

        return view('home', compact(
            'headerCategories',
            'banners',
            /* 'tkdnProducts',
            'umkkProducts',
            'konsolidasiProducts', */
            'allProducts',
            'hasProducts',
            'vendors'
        ));
    }
}
