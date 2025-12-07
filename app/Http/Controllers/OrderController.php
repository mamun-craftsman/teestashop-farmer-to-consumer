<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\Paginator;

class OrderController extends Controller
{
    /**
     * List orders for admin or store manager, with search & filter.
     */
public function index(Request $request)
{
    $user = Auth::user();
    $role = $user->role;
    $perPage = 20;

    $query = Order::with([
        'user:id,username',
        'user.consumer:id,user_id,district_id',
    ]);

    if ($role === 'store_manager') {
        $storeManager   = $user->storeManager;
        $store          = $storeManager?->store;
        $storeDistrictId = $store?->district_id;

        if ($storeDistrictId) {
            $query->whereHas('user.consumer', function ($q) use ($storeDistrictId) {
                $q->where('district_id', $storeDistrictId);
            });
        } else {
            $query->whereRaw('1 = 0');
        }
    }

    if ($request->filled('order_number')) {
        $search = $request->order_number;
        $query->where(function ($q) use ($search) {
            $q->where('order_number', 'like', $search . '%')
              ->where(function ($q2) use ($search) {
                  $q2->where('order_number', $search)
                     ->orWhereRaw('LENGTH(order_number) > ?', [strlen($search)]);
              });
        });
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $orders = $query->orderByDesc('id')->paginate($perPage);

    $payload = $orders->through(function ($o) {
        return [
            'id'            => $o->id,
            'order_number'  => $o->order_number,
            'username'      => $o->user->username ?? '-',
            'total'         => (float) $o->total,
            'address'       => $o->address,
            'contact_phone' => $o->contact_phone,
            'status'        => $o->status,
            'updated_at'    => $o->updated_at->toDateTimeString(),
            'products'      => collect($o->products)->map(fn ($i) => [
                'slug' => $i['product']['slug'] ?? '',
                'qty'  => $i['qty'] ?? 0,
            ]),
        ];
    });

    return response()->json([
        'orders' => [
            'data'         => $payload,
            'current_page' => $orders->currentPage(),
            'last_page'    => $orders->lastPage(),
            'per_page'     => $orders->perPage(),
            'total'        => $orders->total(),
        ],
    ]);
}

    

    /**
     * Update status (admin & store_manager).
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,on_delivery,completed,canceled'
        ]);

        $order = Order::with('user.consumer')->findOrFail($id);
        $user  = Auth::user();

        if ($user->role === 'store_manager') {
            $storeManager   = $user->storeManager;
            $store          = $storeManager?->store;
            $storeDistrictId = $store?->district_id;
            $consumerDistrictId = $order->user?->consumer?->district_id;

            if (!$storeDistrictId || !$consumerDistrictId || $storeDistrictId !== $consumerDistrictId) {
                abort(403, 'Unauthorized');
            }
        }

        $order->status = $request->status;
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated'
        ]);
    }


    /**
     * Delete order (store_manager only if owns, admin otherwise).
     */
    public function delete($id)
    {
        $order = Order::findOrFail($id);
        $user  = Auth::user();

        if ($user->role == 'store_manager') {
            $owns = collect($order->products)
                ->pluck('product.store_manager_id')
                ->contains($user->id);

            abort_unless($owns, 403, 'Unauthorized');
        }

        $order->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    /** 
     * Show the blade for store manager’s dashboard 
     */
    public function viewOrderStoreManager()
    {
        return view('store-manager.order.show');
    }

    /** 
     * Show the blade for admin’s dashboard 
     */
    public function viewOrderAdmin()
    {
        return view('admin.order.show');
    }
}
