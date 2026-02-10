<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PublicController extends Controller
{
    public function products()
    {
        $products = Product::where('stock', '>', 0)
            ->latest()
            ->paginate(12);
            
        return Inertia::render('Public/Products', [
            'products' => $products
        ]);
    }

    public function about()
    {
        return Inertia::render('Public/About');
    }
}