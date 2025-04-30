<?php

namespace App\Http\Controllers;

use App\Models\CashPay;
use App\Models\Category;
use App\Models\Farmer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiteController extends Controller
{
    //

    public function viewShop() {
        return view('shop.show');
    }

    public function viewCheckout()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'You need to login first before placing an order.');
        }
    
        return view('shop.checkout');
    }

    public function viewStore() {
        return view('store');
    }
    public function home() {
        $categories = Category::select('icon', 'name', 'slug')->get();
        return view('front.home', compact('categories'));
    }

    public function viewAdmin()
    {
        // Daily Stats for Charts (last 7 days)
        $days = collect(range(6, 0))->map(function ($offset) {
            return Carbon::today()->subDays($offset)->format('Y-m-d');
        });

        $orderPerDay = $days->mapWithKeys(function ($date) {
            return [$date => Order::whereDate('created_at', $date)->count()];
        });

        $productPerDay = $days->mapWithKeys(function ($date) {
            return [$date => Product::whereDate('created_at', $date)->count()];
        });

        $farmerPerDay = $days->mapWithKeys(function ($date) {
            return [$date => User::where('role', 'farmer')->whereDate('created_at', $date)->count()];
        });

        $consumerPerDay = $days->mapWithKeys(function ($date) {
            return [$date => User::where('role', 'consumer')->whereDate('created_at', $date)->count()];
        });

        // Total Counts
        $total = [
            'farmers' => User::where('role', 'farmer')->count(),
            'consumers' => User::where('role', 'consumer')->count(),
            'smallBusinesses' => User::where('role', 'small_business')->count(),
            'mediumBusinesses' => User::where('role', 'medium_business')->count(),
            'products' => Product::count(),
            'categories' => Category::count(),
            'subcategories' => Subcategory::count(),
        ];

        // Recent Items
        $recentOrders = Order::latest()->take(5)->get();
        $recentFarmers = User::where('role', 'farmer')->latest()->take(5)->get();
        $recentConsumers = User::where('role', 'consumer')->latest()->take(5)->get();
        $recentProducts = Product::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'days',
            'orderPerDay',
            'productPerDay',
            'farmerPerDay',
            'consumerPerDay',
            'total',
            'recentOrders',
            'recentFarmers',
            'recentConsumers',
            'recentProducts'
        ));
    }



public function viewAgent()
{
    $agent = Auth::user()->agent;

    if (!$agent) {
        abort(403, 'Unauthorized access.');
    }

    $agentId = $agent->id;
    // Farmer count under this agent
    $farmerCount = Farmer::where('agent_id', $agentId)->count();

    // Product count under this agent (by their assigned farmers)
    $productCount = Product::where('agent_id', $agentId)->count();

    // Recent cash payments made by the agent
    $cashPays = CashPay::where('sender_id', Auth::id())
                             ->latest()
                             ->take(5)
                             ->get();

    // Latest farmers under this agent
    $recentFarmers = Farmer::where('agent_id', $agentId)
                         ->latest()
                         ->take(5)
                         ->get();

    return view('agent.dashboard', compact(
        'farmerCount',
        'productCount',
        'cashPays',
        'recentFarmers'
    ));
}

public function viewStoreManager(){
    return view('store-manager.dashboard');
}
    
   
}
