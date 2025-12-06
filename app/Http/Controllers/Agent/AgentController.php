<?php

namespace App\Http\Controllers\agent;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\CashPay;
use App\Models\Farmer;
use App\Models\Product;
use App\Models\StoreManager;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgentController extends Controller
{
    //
    public function getMyProducts($agentId)
    {
        $search = request('search');

        $products = Product::with([
            'farmer.user:id,username,image',
            'subcategory:id,name',
            'files:id,product_id,file_path,type'
        ])
            ->where('agent_id', $agentId)
            ->where('stage', 'waiting_for_collection')
            ->when($search, function ($query, $search) {
                $query->whereHas('farmer.user', function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $mapped = $products->getCollection()->map(function ($product) {
            return [
                'id' => $product->id,
                'farmer_name' => $product->farmer->user->username ?? 'Unknown',
                'farmer_id' => $product->farmer_id,
                'farmer_image' => $product->farmer->user->image_url ?? asset('icons/default-user.png'),
                'subcategory_name' => $product->subcategory->name ?? 'N/A',
                'formatted_price' => $product->formattedPrice('farmer'),
                'stock' => $product->stock,
                'unit' => $product->farmer_unit,
                'harvest_date' => $product->harvest_date,
                'files' => $product->files->map(function ($file) {
                    return [
                        'file_path' => asset('storage/' . $file->file_path),
                        'type' => $file->type,
                    ];
                })
            ];
        });

        return response()->json([
            'data' => $mapped,
            'links' => $products->linkCollection()->toArray()
        ]);
    }

    public function changeProductStage($agentId, $productId, $stage)
    {
        // ✅ Allowed stages for agents only
        $allowedStages = [
            'no_demand',
            'collected_by_agent',
            'shipped_to_store',
        ];


        if (!in_array($stage, $allowedStages)) {
            return response()->json(['error' => 'Invalid stage for agent'], 422);
        }


        $product = Product::where('id', $productId)->where('agent_id', $agentId)->first();

        if (!$product) {
            return response()->json(['error' => 'Unauthorized or product not found'], 403);
        }


        $product->stage = $stage;
        if($stage=='shipped_to_store') {
            $agent = Agent::findOrFail($agentId);
            $storeManagerId = $agent->store_manager_id;
            if(!$storeManagerId) {
                return response()->json(['error'=>'You are not assigned to any Store Manager. Contact Admin']);
            }
            $product->store_manager_id = $storeManagerId;
        }
        $product->save();

        return response()->json([
            'success' => true,
            'message' => 'Product stage updated successfully',
            'stage' => $stage
        ]);
    }

    public function productUpdateByAgent($agentId, $productId, Request $request)
    {
        $product = Product::where('agent_id', $agentId)->find($productId);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'This product does not belong to you.'], 403);
        }

        $request->validate([
            'farmer_price' => 'required|numeric|min:0',
            'farmer_unit' => 'required|string|max:50',
            'stock' => 'required|numeric|min:1',
        ]);

        $product->update([
            'farmer_price' => $request->farmer_price,
            'farmer_unit' => $request->farmer_unit,
            'stock' => $request->stock,
            'stage' => 'collected_by_agent'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product Collected. Now you can pay'
        ]);
    }


    public function payToFarmer($agentId, $farmerId, $productId)
    {
        $product = Product::with('subcategory')
            ->where('agent_id', $agentId)
            ->where('farmer_id', $farmerId)
            ->find($productId);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'This product is not assigned to you.'], 403);
        }

        if ($product->stage != 'collected_by_agent') {
            return response()->json(['success' => false, 'message' => 'Payment can only be made after product is collected.'], 422);
        }

        $agentUserName = Auth::user()->id;

        $farmerUserName = $product->farmer->user->id ?? 1;

        CashPay::create([
            'sender_id' => $agentUserName,
            'receiver_id' => $farmerUserName,
            'amount' => $product->farmer_price,
            'note' => 'Payment for ' . ($product->subcategory->name ?? 'product'),
        ]);
        $product->stage = 'paid_to_farmer';
        $product->save();
        return response()->json([
            'success' => true,
            'message' => 'Payment recorded successfully. You have paid the farmer ' . number_format($product->farmer_price) . ' BDT.'
        ]);
    }
    public function changeHarvestDate(Request $request, $agentId, $productId)
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        $product = Product::where('id', $productId)
            ->where('agent_id', $agentId)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'This product does not belong to you or does not exist.'
            ], 403);
        }

        $product->harvest_date = $request->date;
        $product->save();

        return response()->json([
            'success' => true,
            'message' => 'Harvest date updated to ' . date('d M, Y', strtotime($request->date)) . '.'
        ]);
    }

    public function getCollectedProducts($agentId)
    {
        $search = request('search');

        $products = Product::with([
            'farmer.user:id,username,image',
            'subcategory:id,name',
            'files:id,product_id,file_path,type'
        ])
            ->where('agent_id', $agentId)
            ->where('stage', 'collected_by_agent')
            ->when($search, function ($query, $search) {
                $query->whereHas('farmer.user', function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("harvest_date = CURDATE() DESC")
            ->orderBy('harvest_date', 'desc')
            ->paginate(10)
            ->withQueryString();

        $mapped = $products->getCollection()->map(function ($product) {
            return [
                'id' => $product->id,
                'farmer_name' => $product->farmer->user->username ?? 'Unknown',
                'farmer_id' => $product->farmer_id,
                'farmer_image' => $product->farmer->user->image_url ?? asset('icons/default-user.png'),
                'subcategory_name' => $product->subcategory->name ?? 'N/A',
                'formatted_price' => $product->formattedPrice('farmer'),
                'stock' => $product->stock,
                'unit' => $product->farmer_unit,
                'harvest_date' => $product->harvest_date,
                'files' => $product->files->map(function ($file) {
                    return [
                        'file_path' => asset('storage/' . $file->file_path),
                        'type' => $file->type,
                    ];
                })
            ];
        });

        return response()->json([
            'data' => $mapped,
            'links' => $products->linkCollection()->toArray()
        ]);
    }

    public function getPaidProducts($agentId)
    {
        $search = request('search');

        $products = Product::with([
            'farmer.user:id,username,image',
            'subcategory:id,name',
            'files:id,product_id,file_path,type'
        ])
            ->where('agent_id', $agentId)
            ->where('stage', 'paid_to_farmer')
            ->when($search, function ($query, $search) {
                $query->whereHas('farmer.user', function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("harvest_date = CURDATE() DESC")
            ->orderBy('harvest_date', 'desc')
            ->paginate(10)
            ->withQueryString();

        $mapped = $products->getCollection()->map(function ($product) {
            return [
                'id' => $product->id,
                'farmer_name' => $product->farmer->user->username ?? 'Unknown',
                'farmer_id' => $product->farmer_id,
                'farmer_image' => $product->farmer->user->image_url ?? asset('icons/default-user.png'),
                'subcategory_name' => $product->subcategory->name ?? 'N/A',
                'formatted_price' => $product->formattedPrice('farmer'),
                'stock' => $product->stock,
                'unit' => $product->farmer_unit,
                'harvest_date' => $product->harvest_date,
                'files' => $product->files->map(function ($file) {
                    return [
                        'file_path' => asset('storage/' . $file->file_path),
                        'type' => $file->type,
                    ];
                })
            ];
        });

        return response()->json([
            'data' => $mapped,
            'links' => $products->linkCollection()->toArray()
        ]);
    }

    public function getAgents(Request $request)
    {
        $search = $request->input('search');
        $division = $request->input('division_id');
        $district = $request->input('district_id');
        $upazila = $request->input('upazila_id');
        $union = $request->input('union_id');
        
        $agents = Agent::with(['user:id,username,image,status', 'storeManager:id', 'division', 'district', 'upazila', 'union'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('user', fn($q) => $q->where('username', 'like', "%{$search}%"));
            })
            ->when($division, fn($q) => $q->where('division_id', $division))
            ->when($district, fn($q) => $q->where('district_id', $district))
            ->when($upazila, fn($q) => $q->where('upazila_id', $upazila))
            ->when($union, fn($q) => $q->where('union_id', $union))
            ->latest()
            ->paginate(10)
            ->withQueryString();
       
        $data = $agents->getCollection()->map(function ($agent) {
            return [
                'id' => $agent->id,
                'username' => $agent->user->username ?? 'Unknown',
                'image_url' => $agent->user->image_url ?? asset('icons/default-user.png'),
                'status' => $agent->user->status ?? 'N/A',
                'division' => $agent->division->name ?? 'N/A',
                'district' => $agent->district->name ?? 'N/A',
                'upazila' => $agent->upazila->name ?? 'N/A',
                'union' => $agent->union->name ?? 'N/A',
                'preferred_hours' => Carbon::parse($agent->start_time)->format('g:i A') . ' to ' . Carbon::parse($agent->end_time)->format('g:i A'),
                'store_manager' => optional($agent->storeManager?->user)->username,
            ];
        });

        return response()->json([
            'data' => $data,
            'links' => $agents->linkCollection()->toArray()
        ]);
    }

    public function assignUser($agentId, $type, Request $request)
    {
        if (!$request->has('username')) {
            return response()->json(['message' => 'Username is required!'], 400);
        }
        
        $username = $request->username;
        
        $user = User::where('username', $username)->first();
        
        if (!$user) {
            return response()->json(['error' => 'Username not found in the database!'], 404);
        }
        
        if ($user->role != $type) {
            return response()->json(['error' => 'User role does not match the required type!'], 400);
        }
        if ($type == 'farmer') {
            $farmer = Farmer::where('user_id', $user->id)->first();
            if ($farmer) {
                $farmer->agent_id = $agentId;
                $farmer->save();
                return response()->json(['message' => 'Agent assigned to Farmer successfully!'], 200);
            } else {
                return response()->json(['error' => 'Farmer not found!'], 404);
            }
        } elseif ($type == 'store_manager') {
            $storeManager = StoreManager::where('user_id', $user->id)->first();
            $storeManagerId = $storeManager->id;
            if ($storeManagerId) {
                $agent = Agent::findOrFail($agentId);
                $agent->store_manager_id = $storeManagerId;
                $agent->save();
                return response()->json(['message' => 'Agent assigned to Store Manager successfully!'], 200);
            } else {
                return response()->json(['error' => 'Store Manager not found!'], 404);
            }
        }

        return response()->json(['message' => 'Invalid type provided!'], 400);
    }
    public function updateStatus($agentId, $status){
        $agent = Agent::findOrFail($agentId);
        if($agent){
            $user = $agent->user;
            $user->status = $status;
            $user->save();
            return response()->json(['message'=>['success'=>'Agent status updated to '.$status]]);
        }
        else{
            return response()->json(['message'=>['error'=>'Agent not found']]);
        }
        return response()->json(['message'=>['error'=>'An error Occured']]);
    }
}
