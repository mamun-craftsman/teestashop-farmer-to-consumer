<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function confirm(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'cart' => 'required|array|min:1',
            'subtotal' => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();

        try {
            $user = Auth::user();

            $order = Order::create([
                'user_id' => $user->id,
                'subtotal' => $request->subtotal,
                'delivery_charge' => 0, // For now always 0, you explained clearly
                'total' => $request->subtotal,
                'delivery_area' => 'Self-selected',
                'status' => 'pending',
                'address' => $request->address,
                'contact_phone' => $request->phone,
                'products' => $request->cart,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully.',
                'order_id' => $order->id,
            ]);

        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Failed to place order.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    
}
