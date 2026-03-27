<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Vendor::with(['contacts', 'specialities'])
            ->withCount('products')
            ->active()
            ->orderByDesc('is_preferred')
            ->orderBy('name');

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $vendors = $query->paginate(12)->withQueryString();

        return view('catalog.vendors', compact('vendors'));
    }
}
