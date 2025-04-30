<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    // Show store list with filters
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->partials($request);
        }

        return view('admin.store.index');
    }

    // AJAX loaded partial table based on filters/search
    public function partials(Request $request)
    {
        $query = Store::query()->with(['division', 'district', 'upazila', 'union']);

        if ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }
        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        }
        if ($request->filled('upazila_id')) {
            $query->where('upazila_id', $request->upazila_id);
        }
        if ($request->filled('union_id')) {
            $query->where('union_id', $request->union_id);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('contact', 'like', '%' . $request->search . '%');
            });
        }

        $stores = $query->latest()->paginate(10);

        return view('partials.store-list', compact('stores'))->render();
    }

    // Store a new store entry
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'division_id' => 'required|integer',
            'district_id' => 'required|integer',
            'upazila_id' => 'required|integer',
            'union_id' => 'nullable|integer',
            'map_url' => 'nullable|string',
            'status' => 'required|in:Open,Closed,Under Maintenance',
        ]);

        Store::create($validated);

        return response()->json(['success' => true]);
    }

    // Show the create form
    public function create()
    {
        return view('admin.store.create');
    }

    // Show edit form for a store
    public function edit($id)
    {
        $store = Store::findOrFail($id);
        return view('admin.store.edit', compact('store'));
    }

    // Update the store
    public function update(Request $request, $id)
    {
        $store = Store::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'division_id' => 'required|integer',
            'district_id' => 'required|integer',
            'upazila_id' => 'required|integer',
            'union_id' => 'nullable|integer',
            'map_url' => 'nullable|string',
            'status' => 'required|in:Open,Closed,Under Maintenance',
        ]);

        $store->update($validated);

        return response()->json(['success' => true]);
    }

    // Delete a store
    public function destroy($id)
    {
        $store = Store::findOrFail($id);
        $store->delete();

        return response()->json(['success' => true]);
    }

    public function getStore(Request $request)
    {
        $query = Store::query()
            ->where('status', 'open')
            ->with(['division:id,name', 'district:id,name', 'upazila:id,name', 'union:id,name']);
    
        if ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }
        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        }
        if ($request->filled('upazila_id')) {
            $query->where('upazila_id', $request->upazila_id);
        }
        if ($request->filled('union_id')) {
            $query->where('union_id', $request->union_id);
        }
    
        $stores = $query->orderBy('name')->paginate(12); // 12 per page
    
        return response()->json([
            'stores' => [
                'data' => $stores->items(),
                'current_page' => $stores->currentPage(),
                'last_page' => $stores->lastPage(),
                'total' => $stores->total(),
            ]
        ]);
    }
    
}
