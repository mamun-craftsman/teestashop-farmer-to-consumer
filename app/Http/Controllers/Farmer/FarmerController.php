<?php

namespace App\Http\Controllers\Farmer;

use App\Helpers\ImageProcessor;
use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Farmer;
use App\Models\Product;
use App\Models\ProductFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FarmerController extends Controller
{
    //for agent
    public function getFarmersByLocationAndStatus($agentId, $status, Request $request)
    {
        $agent = Agent::findOrFail($agentId);
        $search = $request->input('search');

        $farmers = Farmer::with('user')
            ->where('division_id', $agent->division_id)
            ->where('district_id', $agent->district_id)
            ->where('upazila_id', $agent->upazila_id)
            ->where('union_id', $agent->union_id)
            ->whereHas('user', function ($query) use ($status, $search) {
                $query->where('status', $status);

                if ($search) {
                    $query->where('username', 'like', "%{$search}%");
                }
            })
            ->latest()
            ->paginate(10);

        return response()->json($farmers);
    }

    public function changeStatus($agentId, $farmerId, $status)
    {
        $agent = Agent::findOrFail($agentId);
        $farmer = Farmer::with('user')->findOrFail($farmerId);

        if (
            $farmer->division_id == $agent->division_id &&
            $farmer->district_id == $agent->district_id &&
            $farmer->upazila_id == $agent->upazila_id &&
            $farmer->union_id == $agent->union_id
        ) {
            DB::transaction(function () use ($farmer, $status, $agentId) {
                $farmer->update(['agent_id' => $agentId]);
                $farmer->user->update(['status' => $status]);
            });

            return response()->json(['success' => true, 'message' => 'Status updated to ' . $status]);
        }

        return response()->json(['success' => false, 'error' => 'This farmer is not from your area'], 403);
    }

    //products
    public function createProduct()
    {
        return view('farmer.product.create');
    }
    public function storeProduct(Request $request)
    {
        $request->validate([
            'subcategory_id' => 'required|exists:subcategories,id',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'stock' => 'required|numeric|min:1',
            'harvest_date' => 'required|date',
            'media.*' => 'nullable|file|max:5120|mimes:jpeg,png,jpg,webp,mp4,mov,avi', // Limit to 5MB each
        ]);

        DB::beginTransaction();

        try {
            // Create Product
            $product = Product::create([
                'title' => 'Untitled Product',
                'subcategory_id' => $request->subcategory_id,
                'origin' => Auth::user()->farmer->district->name ?? null,
                'farmer_id' => Auth::user()->farmer->id,
                'agent_id' => Auth::user()->farmer->agent_id,
                'farmer_price' => $request->price,
                'farmer_unit' => $request->unit,
                'stock' => $request->stock,
                'harvest_date' => $request->harvest_date,
            ]);

            // Save Media Files
            if ($request->hasFile('media')) {
                foreach ($request->file('media') as $file) {
                    $ext = $file->getClientOriginalExtension();
                    $filename = uniqid() . '.' . $ext;
                    $path = 'products/' . $filename;

                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        ImageProcessor::processAndSave($file, $path, 300, 300);
                    } else {
                        $file->storeAs('public', $path);
                    }

                    ProductFile::create([
                        'product_id' => $product->id,
                        'file_path' => $path,
                        'type' => Str::startsWith($file->getMimeType(), 'image') ? 'image' : 'video',
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Product added successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to store product.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getMyProducts($farmerId)
    {
        $query = Product::with([
            'subcategory:id,name',
            'files' => function ($q) {
                $q->select('product_id', 'file_path', 'type')
                    ->orderBy('id');
            }
        ])
            ->where('farmer_id', $farmerId)
            ->latest();

        if (request()->has('search')) {
            $search = request('search');
            $query->whereHas('subcategory', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if (request()->has('stage') && request('stage') !== 'all') {
            $query->where('stage', request('stage'));
        }

        $products = $query->paginate(10)->withQueryString();

        $mapped = $products->getCollection()->map(function ($product) {
            return [
                'id' => $product->id,
                'subcategory_name' => $product->subcategory->name ?? 'N/A',
                'thumbnail_image' => $product->files->first()?->file_path ? asset('storage/' . $product->files->first()->file_path) : asset('icons/no-image.png'),
                'stage' => $product->stage,
                'harvest_date' => $product->harvest_date,
                'created_at' => $product->created_at->diffForHumans(),
                'farmer_price' => $product->farmer_price,
                'farmer_unit' => $product->farmer_unit,
            ];
        });

        return response()->json([
            'data' => $mapped,
            'links' => $products->linkCollection()->toArray(),
        ]);
    }

    public function showProducts()
    {
        $farmerId = Auth::user()->farmer->id;
        return view('farmer.product.show', compact('farmerId'));
    }

}
