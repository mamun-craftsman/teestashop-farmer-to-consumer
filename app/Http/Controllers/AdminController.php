<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //
    public function index()
    {
        return view('admin.index');
    }

    public function agents()
    {
        return view('admin.agent.show');
    }

    public function productView()
    {
        return view('admin.product.index');
    }

    public function getProducts(Request $request)
    {
        $query = Product::with([
            'farmer.user',
            'agent.user',
            'storeManager.user',
            'store',
            'files' => function ($q) {
                $q->where(function ($query) {
                    $query->where('is_thumbnail', true)
                        ->orWhere(function ($subquery) {
                            $subquery->whereNull('is_thumbnail')
                                ->orWhere('is_thumbnail', false);
                        });
                });
            }
        ]);

        if ($search = $request->search) {
            $searchBy = $request->search_by ?? 'title';

            if ($searchBy == 'farmer') {
                $query->whereHas('farmer.user', function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%");
                });
            } elseif ($searchBy == 'agent') {
                $query->whereHas('agent.user', function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%");
                });
            } elseif ($searchBy == 'store_manager') {
                $query->whereHas('storeManager.user', function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%");
                });
            } elseif ($searchBy == 'store') {
                $query->whereHas('store', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            } else {
                $query->where('title', 'like', "%{$search}%");
            }
        }

        if ($request->filled('stage')) {
            $query->where('stage', $request->stage);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->latest()->paginate($request->per_page ?? 15)->withQueryString();

        return response()->json([
            'success' => true,
            'products' => $products,
        ]);
    }

    public function editProduct($id) {
        $product = Product::with([
            'files', 
            'subcategory', 
            'category'
        ])->findOrFail($id);
        return view('admin.product.edit', compact('product'));
    }

    public function updateProductStatus($productId, Request $request)
    {
        $request->validate([
            'status' => 'required|in:pending,published,suspended,rejected',
        ]);

        $product = Product::findOrFail($productId);
        $product->status = $request->status;
        $product->save();

        return response()->json([
            'success' => true,
            'message' => 'Product status updated successfully.'
        ]);
    }

    public function updateProductStage($productId, Request $request)
    {
        $request->validate([
            'stage' => 'required|string|max:255',
        ]);

        $product = Product::findOrFail($productId);
        $product->stage = $request->stage;
        $product->save();

        return response()->json([
            'success' => true,
            'message' => 'Product stage updated successfully.'
        ]);
    }

    
}
