<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreController extends Controller
{


    public function index(Request $request)
    {
        $query = StoreManager::with(['user', 'store', 'division', 'district', 'upazila', 'union']);

        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('username', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        $storeManagers = $query->latest()->paginate($request->per_page ?? 15)->withQueryString();

        return response()->json([
            'success' => true,
            'storeManagers' => $storeManagers
        ]);
    }

    // Update Status (activate, deactivate, suspend)
    public function updateStatus(Request $request, $storeManagerId)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,suspended',
        ]);

        $storeManager = StoreManager::with('user')->findOrFail($storeManagerId);

        if ($storeManager->user) {
            $storeManager->user->status = $request->status;
            $storeManager->user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Store Manager status updated successfully.'
        ]);
    }

    // Assign Store
    public function assignStore(Request $request, $storeManagerId)
    {
        $request->validate([
            'store_id' => 'required|exists:stores,id',
        ]);

        $storeManager = StoreManager::findOrFail($storeManagerId);
        $storeManager->store_id = $request->store_id;
        $storeManager->save();

        return response()->json([
            'success' => true,
            'message' => 'Store assigned successfully.'
        ]);
    }

    // Delete Store Manager
    public function destroy($storeManagerId)
    {
        $storeManager = StoreManager::with('user')->findOrFail($storeManagerId);

        if ($storeManager->user) {
            if ($storeManager->user->image && Storage::disk('public')->exists($storeManager->user->image)) {
                Storage::disk('public')->delete($storeManager->user->image);
            }
            $storeManager->user->delete();
        }

        $storeManager->delete();

        return response()->json([
            'success' => true,
            'message' => 'Store Manager deleted successfully.'
        ]);
    }

    public function showStoreManagers() {
        return view('admin.storemanager.show');
    }
}
