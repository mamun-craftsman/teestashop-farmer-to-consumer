<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MediumBusiness;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class MediumBusinessController extends Controller
{
    public function getMediumBusinesses(Request $request)
    {
        $query = MediumBusiness::with(['user', 'division', 'district', 'upazila', 'union']);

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

        $mediumBusinesses = $query->latest()->paginate($request->per_page ?? 15)->withQueryString();

        return response()->json([
            'success' => true,
            'mediumBusinesses' => $mediumBusinesses,
        ]);
    }

    public function updateStatus($id, Request $request)
    {
        $business = MediumBusiness::findOrFail($id);

        if ($business->user) {
            $business->user->status = $request->status;
            $business->user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.',
        ]);
    }

    public function deleteMediumBusiness($id)
    {
        $business = MediumBusiness::with('user')->findOrFail($id);

        if ($business->user) {
            if ($business->user->image && Storage::disk('public')->exists($business->user->image)) {
                Storage::disk('public')->delete($business->user->image);
            }
            $business->user->delete();
        }

        $business->delete();

        return response()->json([
            'success' => true,
            'message' => 'Medium Business deleted successfully.',
        ]);
    }

    public function viewTradeCertificate($id)
    {
        $business = MediumBusiness::findOrFail($id);

        if (!$business->trade_certificate) {
            abort(404, 'Trade Certificate not found.');
        }

        $path = storage_path('app/public/' . $business->trade_certificate);

        if (!file_exists($path)) {
            abort(404, 'File does not exist.');
        }

        $mime = mime_content_type($path);

        if ($mime == 'application/pdf') {
            return response()->file($path);
        } else {
            return response()->file($path, [
                'Content-Type' => $mime,
            ]);
        }
    }

    public function showMediumBusiness() {
        return view('admin.mediumbusiness.show');
    }
}
