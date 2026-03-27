<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProductController extends Controller
{
    public function show(string $slug): View
    {
        $product = Product::with(['images', 'vendor', 'category', 'brand'])
            ->where('slug', $slug)
            ->active()
            ->first();

        if (! $product) {
            throw new NotFoundHttpException('Product not found');
        }

        $relatedProducts = Product::with(['images', 'vendor'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->take(4)
            ->get();

        return view('catalog.product', compact('product', 'relatedProducts'));
    }
}
