<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\Consumer;
use App\Models\SmallBusiness;
use App\Models\MediumBusiness;
use App\Models\Order;
use App\Models\User;

class UserController extends Controller
{
    public function viewProfile($userName) {
        return view('user.profile');
    }
    public function getProfile()
    {
        $user = Auth::user();

        if ($user->role == 'consumer') {
            $profile = Consumer::with(['division', 'district', 'upazila', 'union'])
                        ->where('user_id', $user->id)
                        ->first();
        } elseif ($user->role == 'small_business') {
            $profile = SmallBusiness::with(['division', 'district', 'upazila', 'union'])
                        ->where('user_id', $user->id)
                        ->first();
        } elseif ($user->role == 'medium_business') {
            $profile = MediumBusiness::with(['division', 'district', 'upazila', 'union'])
                        ->where('user_id', $user->id)
                        ->first();
        } else {
            return response()->json(['message' => 'Invalid user role.'], 404);
        }

        return response()->json([
            'user' => $user,
            'profile' => $profile
        ]);
    }

    public function updateProfile(Request $request)
    {
        $userId = Auth::user()->id;
        $user = User::findOrFail($userId);
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'image' => 'nullable|image|max:2048',
            'division_id' => 'required|exists:divisions,id',
            'district_id' => 'required|exists:districts,id',
            'upazila_id' => 'required|exists:upazilas,id',
            'union_id' => 'nullable|exists:unions,id',
            'address' => 'nullable|string|max:255',
            'current_password' => 'nullable|string',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->fill([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        if ($request->hasFile('image')) {
            if ($user->image && Storage::exists($user->image)) {
                Storage::delete($user->image);
            }
            $user->image = $request->file('image')->store('profile-images', 'public');
        }

        if ($request->filled('current_password') && $request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json(['message' => 'Current password is incorrect.'], 422);
            }
            $user->password = bcrypt($request->new_password);
        }

        if ($user->isDirty()) {
            $user->save();
        }

        if ($user->role == 'consumer') {
            $profile = Consumer::firstOrNew(['user_id' => $user->id]);
            $profile->village = $request->village;
        } elseif ($user->role == 'small_business') {
            $profile = SmallBusiness::firstOrNew(['user_id' => $user->id]);
            $profile->address = $request->address;
        } elseif ($user->role == 'medium_business') {
            $profile = MediumBusiness::firstOrNew(['user_id' => $user->id]);
            $profile->address = $request->address;
        } else {
            return response()->json(['message' => 'Invalid user role.'], 404);
        }

        $profile->division_id = $request->division_id;
        $profile->district_id = $request->district_id;
        $profile->upazila_id = $request->upazila_id;
        $profile->union_id = $request->union_id;
        $profile->email = $user->email;
        $profile->phone = $user->phone;
        $profile->save();

        return response()->json(['message' => 'Profile updated successfully.']);
    }

    public function getCurrentOrders()
    {
        $orders = Order::where('user_id', Auth::id())
                    ->whereIn('status', ['pending', 'processing', 'on_delivery'])
                    ->latest()
                    ->get();

        return response()->json(['orders' => $orders]);
    }

    public function getOrderHistory()
    {
        $orders = Order::where('user_id', Auth::id())
                    ->whereIn('status', ['completed', 'canceled'])
                    ->latest()
                    ->get();

        return response()->json(['orders' => $orders]);
    }

    public function cancelOrder($orderId)
    {
        $order = Order::where('id', $orderId)
                    ->where('user_id', Auth::id())
                    ->where('status', 'pending')
                    ->first();

        if (!$order) {
            return response()->json(['message' => 'Order cannot be canceled.'], 422);
        }

        $order->status = 'canceled';
        $order->save();

        return response()->json(['message' => 'Order canceled successfully.']);
    }
}
