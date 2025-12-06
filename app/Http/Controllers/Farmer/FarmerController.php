<?php

namespace App\Http\Controllers\Farmer;

use App\Helpers\BanglaHelper;
use App\Helpers\ImageProcessor;
use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Farmer;
use App\Models\Product;
use App\Models\ProductFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class FarmerController extends Controller
{
    //for agent
    public function getFarmersByLocationAndStatus($agentId, $status, Request $request)
    {
        $agent = Agent::findOrFail($agentId);
        $search = $request->input('search');

        $query = Farmer::query()
            ->select('farmers.*', 'users.name', 'users.phone', 'users.image', 'users.status', 'users.role')
            ->join('users', 'farmers.user_id', '=', 'users.id')
            ->where('farmers.division_id', $agent->division_id)
            ->where('farmers.district_id', $agent->district_id)
            ->where('users.status', $status);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', $search . '%')
                    ->orWhere('users.phone', 'like', $search . '%');
            });
        }

        $query->orderByRaw("
        CASE 
            WHEN farmers.union_id = {$agent->union_id} THEN 1
            WHEN farmers.upazila_id = {$agent->upazila_id} THEN 2
            ELSE 3
        END,
        farmers.created_at DESC
    ");

        $farmers = $query->paginate(10);

        $farmers->getCollection()->transform(function ($farmer) {
            $farmer->user = [
                'name' => $farmer->name,
                'phone' => $farmer->phone,
                'image' => $farmer->image,
                'status' => $farmer->status,
                'role' => $farmer->role
            ];
            unset($farmer->name, $farmer->phone, $farmer->image, $farmer->status, $farmer->role);
            return $farmer;
        });

        return response()->json($farmers);
    }


    public function changeStatus($agentId, $farmerId, $status)
    {
        $validStatuses = ['active', 'inactive', 'suspended', 'pending'];

        if (!in_array($status, $validStatuses)) {
            return response()->json(['success' => false, 'error' => 'Invalid status'], 400);
        }

        $agent = Agent::findOrFail($agentId);
        $farmer = Farmer::with('user')->findOrFail($farmerId);

        if (
            $farmer->division_id != $agent->division_id ||
            $farmer->district_id != $agent->district_id
        ) {
            return response()->json(['success' => false, 'error' => 'This farmer is not from your district'], 403);
        }

        try {
            DB::transaction(function () use ($farmer, $status, $agentId) {
                $farmer->update(['agent_id' => $agentId]);
                $farmer->user->update(['status' => $status]);
            });

            return response()->json(['success' => true, 'message' => 'Status updated to ' . $status]);
        } catch (\Exception $e) {
            Log::error('Status update failed', [
                'agent_id' => $agentId,
                'farmer_id' => $farmerId,
                'status' => $status,
                'error' => $e->getMessage()
            ]);

            return response()->json(['success' => false, 'error' => 'Failed to update status'], 500);
        }
    }


    //products
    public function createProduct()
    {
        return view('farmer.product.create');
    }
public function storeProduct(Request $request)
{
    $request->merge([
        'price' => BanglaHelper::ConvertNumber($request->price),
        'stock' => BanglaHelper::ConvertNumber($request->stock),
    ]);

    $validator = Validator::make($request->all(), [
        'subcategory_id' => 'required|exists:subcategories,id',
        'price' => 'required|numeric|min:1',
        'unit' => 'required|string|max:50',
        'stock' => 'required|numeric|min:1',
        'harvest_date' => 'required|date|after_or_equal:today',
        'media' => 'nullable|array|max:3',
        'media.*' => 'file|max:102400|mimes:jpeg,png,jpg,webp,mp4,mov',
    ]);

    if ($validator->fails()) {
        $firstError = $validator->errors()->first();
        return response()->json([
            'success' => false,
            'message' => $firstError
        ], 422);
    }

    DB::beginTransaction();

    try {
        $farmer = Auth::user()->farmer;

        $product = Product::create([
            'title' => 'Untitled Product',
            'subcategory_id' => $request->subcategory_id,
            'origin' => $farmer->district->name ?? null,
            'farmer_id' => $farmer->id,
            'agent_id' => $farmer->agent_id,
            'farmer_price' => $request->price,
            'farmer_unit' => $request->unit,
            'stock' => $request->stock,
            'harvest_date' => $request->harvest_date,
        ]);

        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                try {
                    $ext = $file->getClientOriginalExtension();
                    $filename = $farmer->id . '_' . time() . '_' . $file->getClientOriginalName() . '.' . $ext;
                    $path = 'products/' . $filename;

                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp'])) {
                        $processed = ImageProcessor::resizeToFixed($file, 400, 600);
                        ImageProcessor::save($processed, $path);
                    } else {
                        $file->storeAs('public', $path);
                    }

                    ProductFile::create([
                        'product_id' => $product->id,
                        'file_path' => $path,
                        'type' => Str::startsWith($file->getMimeType(), 'image') ? 'image' : 'video',
                    ]);
                } catch (\Exception $fileException) {
                    Log::warning('File upload failed for product', [
                        'product_id' => $product->id,
                        'filename' => $file->getClientOriginalName(),
                        'error' => $fileException->getMessage()
                    ]);
                }
            }
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Your product is now listed for sale!'
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('Product creation failed', [
            'farmer_id' => Auth::user()->farmer->id ?? null,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Unable to add product. Please try again.'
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
