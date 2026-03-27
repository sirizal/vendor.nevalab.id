<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Vendor;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class VendorController extends Controller
{
    public function show(string $slug): View
    {
        $vendor = Vendor::with(['contacts', 'specialities.category'])
            ->where('slug', $slug)
            ->active()
            ->first();

        if (! $vendor) {
            throw new NotFoundHttpException('Vendor not found');
        }

        $products = Product::with(['images', 'category', 'brand'])
            ->where('vendor_id', $vendor->id)
            ->active()
            ->latest()
            ->paginate(12);

        return view('catalog.vendor', compact('vendor', 'products'));
    }
}
