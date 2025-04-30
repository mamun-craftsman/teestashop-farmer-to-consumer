<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.category.index');
    }

    public function allCategoriesJson()
    {
        return Category::select('id', 'name', 'icon')->orderBy('name')->get();
    }

    public function allSubcategoriesJson() {
        return Subcategory::select('id', 'name')->orderBy('name')->get();
    }

    public function allUnitsJson() {
        return Unit::select('id', 'name')->orderBy('name')->get();
    }

    public function partials(Request $request, $mode)
    {
        $search = $request->query('search');

        if ($mode == 'category') {
            $categories = Category::when($search, fn($q) => $q->where('name', 'like', "%$search%"))
                ->latest()
                ->paginate(10);

            return view('partials.category', [
                'categories' => $categories,
                'mode' => 'category'
            ]);
        } elseif ($mode == 'subcategory') {
            $subcategories = Subcategory::with('category')
                ->when($search, fn($q) => $q->where('name', 'like', "%$search%"))
                ->latest()
                ->paginate(10);

            return view('partials.category', [
                'subcategories' => $subcategories,
                'mode' => 'subcategory'
            ]);
        }

        return response()->json(['message' => 'Invalid mode'], 400);
    }


    public function store(Request $request, $mode)
    {
        // Validate and save as before…
        try {
            if ($mode === 'category') {
                $data = $request->validate([
                    'name' => 'required|string|max:255',
                    'icon' => 'nullable|image|max:2048',
                ]);
                if ($request->hasFile('icon')) {
                    $data['icon'] = $request->file('icon')
                                       ->store('category-images','public');
                }
                Category::create($data);
            } else {
                $data = $request->validate([
                    'name' => 'required|string|max:255',
                    'category_id' => 'required|exists:categories,id',
                ]);
                Subcategory::create($data);
            }
            return response()->json(['success' => true]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong.',
            ], 500);
        }
    }



    public function update(Request $request, $mode, $id)
    {
        if ($mode == 'category') {
            $category = Category::findOrFail($id);

            $data = $request->validate([
                'name' => 'required|string|max:255',
                'icon' => 'nullable|image|max:2048'
            ]);

            if ($request->hasFile('icon')) {
                // Delete old image
                if ($category->icon && Storage::disk('public')->exists($category->icon)) {
                    Storage::disk('public')->delete($category->icon);
                }

                // Store new image
                $data['icon'] = $request->file('icon')->store('category-images', 'public');
            }

            $category->update($data);
        } elseif ($mode == 'subcategory') {
            $subcategory = Subcategory::findOrFail($id);

            $data = $request->validate([
                'name' => 'required|string|max:255',
                'category_id' => 'required|exists:categories,id',
            ]);

            $subcategory->update($data);
        } else {
            return response()->json(['error' => 'Invalid mode'], 400);
        }

        return response()->json(['success' => true]);
    }



    public function destroy($mode, $id)
    {
        if ($mode == 'category') {
            $category = Category::findOrFail($id);

            // Delete icon from storage if exists
            if ($category->icon && Storage::disk('public')->exists($category->icon)) {
                Storage::disk('public')->delete($category->icon);
            }

            $category->delete();
        } elseif ($mode == 'subcategory') {
            $subcategory = Subcategory::findOrFail($id);
            $subcategory->delete();
        } else {
            return response()->json(['error' => 'Invalid mode'], 400);
        }

        return response()->json(['success' => true]);
    }


    //apis for frontend 

    public function shopCategoriesJson()
    {
        $categories = Category::with(['subcategories:id,category_id,name,slug'])
            ->select('id', 'name', 'slug')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'categories' => $categories,
        ]);
    }

    public function subcategoriesByCategory($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $subcategories = $category->subcategories()
            ->select('id', 'name', 'slug')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'subcategories' => $subcategories,
        ]);
    }


}
