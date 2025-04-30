<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Farmer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FarmerController extends Controller
{
    //
    public function index(Request $request)
    {
        $query = Farmer::with([
            'user:id,username,image,status',
            'division:id,name',
            'district:id,name',
            'upazila:id,name',
            'union:id,name',
        ]);

        if ($search = $request->search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        $farmers = $query->latest()->paginate($request->per_page ?? 15)->withQueryString();

        $data = $farmers->through(function ($farmer) {
            return [
                'id' => $farmer->id,
                'username' => $farmer->user->username ?? '-',
                'image' => $farmer->user->image ?? null,
                'status' => $farmer->user->status ?? 'inactive',
                'division' => $farmer->division->name ?? '-',
                'district' => $farmer->district->name ?? '-',
                'upazila' => $farmer->upazila->name ?? '-',
                'union' => $farmer->union->name ?? '-',
                'village' => $farmer->village ?? '-',
                'nid' => $farmer->nid ?? '-',
                'subcategories' => $farmer->subcategory_list->pluck('name')->toArray(),
            ];
        });

        return response()->json([
            'success' => true,
            'farmers' => $data,
        ]);
    }

    public function showFarmers() {
        return view('admin.farmer.show');
    }
    public function updateStatus(Request $request, $farmerId)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,suspended',
        ]);

        $farmer = Farmer::with('user')->findOrFail($farmerId);

        if ($farmer->user) {
            $farmer->user->status = $request->status;
            $farmer->user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Farmer status updated successfully.'
        ]);
    }

    public function destroy($farmerId)
    {
        $farmer = Farmer::with('user')->findOrFail($farmerId);

        if ($farmer->user) {
            if ($farmer->user->image && Storage::disk('public')->exists($farmer->user->image)) {
                Storage::disk('public')->delete($farmer->user->image);
            }

            $farmer->user->delete();
        }

        $farmer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Farmer deleted successfully.'
        ]);
    }
}
