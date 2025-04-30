<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Consumer;
use Illuminate\Support\Facades\Storage;

class ConsumerController extends Controller
{
    public function getConsumers(Request $request)
    {
        $query = Consumer::with(['user', 'division', 'district', 'upazila', 'union']);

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

        $consumers = $query->latest()->paginate($request->per_page ?? 15)->withQueryString();

        return response()->json([
            'success' => true,
            'consumers' => $consumers,
        ]);
    }

    public function updateStatus($id, Request $request)
    {
        $consumer = Consumer::findOrFail($id);

        if ($consumer->user) {
            $consumer->user->status = $request->status;
            $consumer->user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.',
        ]);
    }

    public function deleteConsumer($id)
    {
        $consumer = Consumer::with('user')->findOrFail($id);

        if ($consumer->user) {
            // Delete user profile image if exists
            if ($consumer->user->image && Storage::disk('public')->exists($consumer->user->image)) {
                Storage::disk('public')->delete($consumer->user->image);
            }
            $consumer->user->delete();
        }

        $consumer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Consumer deleted successfully.',
        ]);
    }

    public function showConsumer() {
        return view('admin.consumer.show');
    }
}
