<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SmallBusiness;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SmallBusinessController extends Controller
{
    public function getSmallBusinesses(Request $request)
    {
        $query = SmallBusiness::with(['user', 'division', 'district', 'upazila', 'union']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = $request->status;
            $query->whereHas('user', function ($q) use ($status) {
                $q->where('status', $status);
            });
        }

        $smallBusinesses = $query->latest()->paginate($request->per_page ?? 15)->withQueryString();

        foreach ($smallBusinesses as $business) {
            $business->desired_list = $business->desired_list;
        }

        return response()->json([
            'success' => true,
            'smallBusinesses' => $smallBusinesses,
        ]);
    }

    public function updateStatus($id, Request $request)
    {
        $smallBusiness = SmallBusiness::findOrFail($id);
        $user = $smallBusiness->user;

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found for this Small Business.'
            ], 404);
        }

        $request->validate([
            'status' => 'required|in:active,inactive,suspended'
        ]);

        $user->status = $request->status;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => "Status updated to {$user->status} successfully."
        ]);
    }

    public function deleteSmallBusiness($id)
    {
        $business = SmallBusiness::with('user')->findOrFail($id);

        if ($business->user) {
            if ($business->user->image && Storage::disk('public')->exists($business->user->image)) {
                Storage::disk('public')->delete($business->user->image);
            }
            $business->user->delete();
        }

        $business->delete();

        return response()->json([
            'success' => true,
            'message' => 'Small Business deleted successfully.',
        ]);
    }


    public function showSmallBusiness()
    {
        return view('admin.smallbusiness.show');
    }
}
