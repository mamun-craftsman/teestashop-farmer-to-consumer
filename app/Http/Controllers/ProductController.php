<?php

namespace App\Http\Controllers;

use App\Helpers\ImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use App\Models\StoreManager;
use App\Models\Unit;

class ProductController extends Controller
{
    public function deleteProductWithFiles($role, $productId)
    {
        $product = Product::with('files')->findOrFail($productId);
        $user = Auth::user();
        switch ($role) {
            case 'farmer':
                if (!$user->farmer || $user->farmer->id != $product->farmer_id) {
                    return response()->json(['error' => 'Unauthorized'], 403);
                } else if ($product->stage != 'waiting_for_collection' && $product->stage != 'no_demand') {
                    return response()->json(['success' => false, 'message' => 'It is collected. You can delete it no more']);
                }
                break;

            case 'agent':
                if (!$user->agent || $user->agent->id != $product->agent_id) {
                    return response()->json(['error' => 'Unauthorized'], 403);
                }
                break;

            case 'store_manager':
                if (!$user->storeManager || $user->storeManager->id != $product->store_manager_id) {
                    return response()->json(['error' => 'Unauthorized'], 403);
                }
                break;
            case 'admin':
                if ($user->role != 'admin') {
                    return response()->json(['error' => 'Unauthorized'], 403);
                }
                break;
            default:
                return response()->json(['error' => 'Invalid role'], 400);
        }

        foreach ($product->files as $file) {
            Storage::disk('public')->delete($file->file_path);
            $file->delete();
        }

        $product->delete();

        return response()->json(['success' => true, 'message' => 'Product and associated files deleted successfully']);
    }

    public function getProductForStoreManager($storeManagerId)
    {
        try {
            $products = Product::with(['files' => function ($query) {
                $query->select('id', 'product_id', 'file_path', 'type')
                    ->orderBy('created_at', 'asc');
            }])
                ->where('store_manager_id', $storeManagerId)
                ->when(request('search'), function ($query) {
                    $query->where('title', 'like', '%' . request('search') . '%');
                })
                ->when(request('status'), function ($query) {
                    $query->where('status', request('status'));
                })
                ->when(request('stage'), function ($query) {
                    $query->where('stage', request('stage'));
                })
                ->orderBy('created_at', 'desc')
                ->paginate(request('per_page', 15))
                ->withQueryString();

            // Return the necessary product details for frontend consumption
            $formattedProducts = $products->map(function ($product) {
                $firstImage = $product->files->first();
                $unit = Unit::where('id', $product->mrp_unit)->first();
                $formattedPrice = $product->stage == 'ready_to_sell'
                    ? $product->mrp_price . '/' . $unit->name
                    : $product->formattedPrice('farmer');

                return [
                    'id' => $product->id,
                    'title' => $product->title,
                    'image' => $firstImage ? $firstImage->file_path : null,
                    'formatted_price' => $formattedPrice,
                    'subcategory_name' => $product->subcategory ? $product->subcategory->name : 'N/A',
                    'status' => $product->status
                ];
            });

            return response()->json([
                'success' => true,
                'products' => $formattedProducts,
                'filters' => [
                    'stages' => Product::distinct('stage')->where('store_manager_id', $storeManagerId)->pluck('stage'),
                    'statuses' => Product::distinct('status')->where('store_manager_id', $storeManagerId)->pluck('status'),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch products',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }


    public function updateProductStatus($storeManagerId, $productId, $status)
    {
        try {
            // Find the product by its ID
            $product = Product::where('id', $productId)
                ->where('store_manager_id', $storeManagerId)
                ->first();

            // If product not found or doesn't belong to the store manager
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found or you do not have permission to update this product.'
                ], 404);
            }

            // Update the status of the product
            $product->status = $status;
            $product->save();

            return response()->json([
                'success' => true,
                'message' => 'Product status updated successfully.',
                'product' => [
                    'id' => $product->id,
                    'status' => $product->status
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update product status.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function updateProductStage($storeManagerId, $productId, $stage)
    {
        try {
            $product = Product::where('id', $productId)
                ->where('store_manager_id', $storeManagerId)
                ->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found or you do not have permission to update this product.'
                ], 404);
            }
            $storeManager = StoreManager::findOrFail($storeManagerId);

            $product->stage = $stage;
            $product->store_id = $storeManager->store_id;
            $product->save();

            return response()->json([
                'success' => true,
                'message' => 'Product stage updated successfully.',
                'product' => [
                    'id' => $product->id,
                    'stage' => $product->stage,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update product stage.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function publishProduct($productId)
    {
        $user = Auth::user();
        //dd($user->storeManager->store_id);
        $product = Product::with('files')
            ->when($user->role != 'admin', function ($query) use ($user) {
                $query->where('store_manager_id', $user->storeManager->id);
            })
            ->where('id', $productId)
            ->firstOrFail();
        

        $watermarkPath = public_path('icons/teesta.png');
        $validImageData = request()->input('images', []); // [{id, caption, is_public}]
        $keepIds = array_column($validImageData, 'id');

        // Delete unused images
        foreach ($product->files as $file) {
            if (!in_array($file->id, $keepIds)) {
                Storage::disk('public')->delete($file->file_path);
                $file->delete();
            }
        }

        foreach ($validImageData as $img) {
            $file = $product->files->where('id', $img['id'])->first();
            if ($file) {
                $file->caption = $img['caption'] ?? $file->caption;
                $file->is_public = $img['is_public'] ?? $file->is_public;
                $file->save();

                if ($file->is_public) {
                    $filePath = storage_path('app/public/' . $file->file_path);
                    if (file_exists($filePath) && $product->processed!=1) {
                        $image = ImageProcessor::addWatermark($filePath, $watermarkPath);
                        ImageProcessor::save($image, $file->file_path);
                       
                    }
                }
            }
        }
        $product->processed = 1;
        $product->save();
        // Set thumbnail
        if (request()->filled('thumbnail_id')) {
            $product->files()->update(['is_thumbnail' => false]);

            $thumb = $product->files()->where('id', request('thumbnail_id'))->first();
            if ($thumb) {
                $thumb->is_thumbnail = true;
                $thumb->save();
            }
        }


        // Update product
        $product->update([
            'title' => request('title'),
            'store_id'=> $user->storeManager->store_id,
            'slug' => request('slug'),
            'category_id' => request('category_id'),
            'subcategory_id' => request('subcategory_id'),
            'tags' => request('tags'),
            'special_badge' => request('special_badge'),
            'featured' => request('is_featured') ? true : false,
            'sbusiness_price' => request('sbusiness_price'),
            'sbusiness_unit' => request('sbusiness_unit'),
            'mbusiness_price' => request('mbusiness_price'),
            'mbusiness_unit' => request('mbusiness_unit'),
            'mrp_price' => request('mrp_price'),
            'mrp_unit' => request('mrp_unit'),
            'description' => request('description'),
            'stage' => 'ready_to_sell',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product published successfully.'
        ]);
    }
}
