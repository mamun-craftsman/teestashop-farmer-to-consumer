<?php

namespace App\Http\Controllers\StoreManager;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ViewController extends Controller
{
    //
    public function index() {
        return view('store-manager.index');
    }
    public function products() {
        $storeManagerId = Auth::user()->storeManager->id;
        return view('store-manager.product.show', compact('storeManagerId'));
    }
    public function edit($productId)
    {
        $product = Product::with([
            'files', 
            'subcategory', 
            'category'
        ])->findOrFail($productId);

        return view('store-manager.product.edit', compact('product'));
    }

}
