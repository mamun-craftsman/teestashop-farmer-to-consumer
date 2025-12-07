<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    public function allProducts(Request $request)
    {
        $user = Auth::user();
        $role = $user->role ?? 'consumer';
        $showingAllProducts = false;

        $query = Product::with([
            'thumbnailFile:id,product_id,file_path,is_thumbnail',
            'mrpUnit:id,name',
            'sbusinessUnit:id,name',
            'mbusinessUnit:id,name',
        ])
            ->where('status', 'published');

        if ($request->filled('search')) {
            $search = strtolower($request->search);
            
            $query->where(function ($q) use ($search) {
                $q->whereRaw("LOWER(tags) LIKE ?", ["%{$search}%"]);
                $q->orWhereRaw("SOUNDEX(tags) = SOUNDEX(?)", [$search]);
                foreach (explode(' ', $search) as $part) {
                    $q->orWhereRaw("LOWER(tags) LIKE ?", ["%{$part}%"]);
                }
            });
        }

        if ($request->only_local == 1 && $user) {
            if ($role == 'consumer') {
                $profile = $user->consumer;
            } elseif ($role == 'small_business') {
                $profile = $user->smallBusiness;
            } elseif ($role == 'medium_business') {
                $profile = $user->mediumBusiness;
            } else {
                $profile = null;
            }

            $districtId = optional($profile)->district_id;
            if ($districtId) {
                $localQuery = clone $query;
                $localQuery->whereHas('store', function ($q) use ($districtId) {
                    $q->where('district_id', $districtId);
                });

                $localCount = $localQuery->count();

                if ($localCount > 0 || $districtId==null) {
                    $query = $localQuery;
                } else {
                    $showingAllProducts = true;
                }
            }
        }

        if ($request->sort_by == 'low-high') {
            $query->orderBy('mrp_price', 'asc');
        } elseif ($request->sort_by == 'high-low') {
            $query->orderBy('mrp_price', 'desc');
        } else {
            $query->latest('id');
        }

        $products = $query->paginate(20);

        return response()->json([
            'products' => [
                'data' => $products->map(function ($product) use ($role) {
                    if ($role == 'small_business') {
                        $price = $product->sbusiness_price;
                        $unitName = optional($product->sbusinessUnit)->name ?: 'Unit';
                    } elseif ($role == 'medium_business') {
                        $price = $product->mbusiness_price;
                        $unitName = optional($product->mbusinessUnit)->name ?: 'Unit';
                    } else {
                        $price = $product->mrp_price;
                        $unitName = optional($product->mrpUnit)->name ?: 'Unit';
                    }

                    return [
                        'id' => $product->id,
                        'title' => $product->title,
                        'slug' => $product->slug,
                        'price' => (float)$price,
                        'unit_name' => $unitName,
                        'thumbnail_image' => optional($product->thumbnailFile)->file_path,
                        'special_badge' => $product->special_badge,
                        'store_manager_id' => $product->store_manager_id,
                    ];
                })->toArray(),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'total' => $products->total(),
                'per_page' => $products->perPage(),
            ],
            'showing_all_products' => $showingAllProducts,
        ]);
    }

    public function productsByCategory(Request $request, $categorySlug)
    {
        $user = Auth::user();
        $role = $user ? $user->role : 'consumer';
        $showingAllProducts = false;

        $query = Product::with([
            'thumbnailFile:id,product_id,file_path,is_thumbnail',
            'mrpUnit:id,name',
            'sbusinessUnit:id,name',
            'mbusinessUnit:id,name',
        ])
            ->whereHas('category', fn($q) => $q->where('slug', $categorySlug))
            ->where('status', 'published');

        if ($request->only_local && $user) {
            if ($role == 'consumer') {
                $profile = $user->consumer;
            } elseif ($role == 'small_business') {
                $profile = $user->smallBusiness;
            } elseif ($role == 'medium_business') {
                $profile = $user->mediumBusiness;
            } else {
                $profile = null;
            }

            $districtId = optional($profile)->district_id;

            if ($districtId) {
                $localQuery = clone $query;
                $localQuery->whereHas('store', function ($q) use ($districtId) {
                    $q->where('district_id', $districtId);
                });

                $localCount = $localQuery->count();

                if ($localCount > 0) {
                    $query = $localQuery;
                } else {
                    $showingAllProducts = true;
                }
            }
        }

        if ($request->sort_by == 'low-high') {
            $query->orderBy('mrp_price', 'asc');
        } elseif ($request->sort_by == 'high-low') {
            $query->orderBy('mrp_price', 'desc');
        } else {
            $query->latest();
        }

        $products = $query->paginate(20);

        return response()->json([
            'products' => [
                'data' => $products->map(function ($product) use ($role) {
                    if ($role == 'small_business') {
                        $price = $product->sbusiness_price;
                        $unitName = optional($product->sbusinessUnit)->name ?? 'Unit';
                    } elseif ($role == 'medium_business') {
                        $price = $product->mbusiness_price;
                        $unitName = optional($product->mbusinessUnit)->name ?? 'Unit';
                    } else {
                        $price = $product->mrp_price;
                        $unitName = optional($product->mrpUnit)->name ?? 'Unit';
                    }

                    return [
                        'id' => $product->id,
                        'title' => $product->title,
                        'slug' => $product->slug,
                        'price' => (float) $price,
                        'unit_name' => $unitName,
                        'thumbnail_image' => optional($product->thumbnailFile)->file_path,
                        'special_badge' => $product->special_badge,
                    ];
                }),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'total' => $products->total(),
                'per_page' => $products->perPage(),
            ],
            'showing_all_products' => $showingAllProducts,
        ]);
    }

    public function productsBySubcategory(Request $request, $categorySlug, $subcategorySlug)
    {
        $user = Auth::user();
        $role = $user ? $user->role : 'consumer';
        $showingAllProducts = false;

        $query = Product::with([
            'thumbnailFile:id,product_id,file_path,is_thumbnail',
            'mrpUnit:id,name',
            'sbusinessUnit:id,name',
            'mbusinessUnit:id,name',
        ])
            ->whereHas('category', fn($q) => $q->where('slug', $categorySlug))
            ->whereHas('subcategory', fn($q) => $q->where('slug', $subcategorySlug))
            ->where('status', 'published');

        if ($request->only_local && $user) {
            if ($role == 'consumer') {
                $profile = $user->consumer;
            } elseif ($role == 'small_business') {
                $profile = $user->smallBusiness;
            } elseif ($role == 'medium_business') {
                $profile = $user->mediumBusiness;
            } else {
                $profile = null;
            }

            $districtId = optional($profile)->district_id;

            if ($districtId) {
                $localQuery = clone $query;
                $localQuery->whereHas('store', function ($q) use ($districtId) {
                    $q->where('district_id', $districtId);
                });

                $localCount = $localQuery->count();

                if ($localCount > 0) {
                    $query = $localQuery;
                } else {
                    $showingAllProducts = true;
                }
            }
        }

        if ($request->sort_by == 'low-high') {
            $query->orderBy('mrp_price', 'asc');
        } elseif ($request->sort_by == 'high-low') {
            $query->orderBy('mrp_price', 'desc');
        } else {
            $query->latest();
        }

        $products = $query->paginate(20);

        return response()->json([
            'products' => [
                'data' => $products->map(function ($product) use ($role) {
                    if ($role == 'small_business') {
                        $price = $product->sbusiness_price;
                        $unitName = optional($product->sbusinessUnit)->name ?? 'Unit';
                    } elseif ($role == 'medium_business') {
                        $price = $product->mbusiness_price;
                        $unitName = optional($product->mbusinessUnit)->name ?? 'Unit';
                    } else {
                        $price = $product->mrp_price;
                        $unitName = optional($product->mrpUnit)->name ?? 'Unit';
                    }

                    return [
                        'id' => $product->id,
                        'title' => $product->title,
                        'slug' => $product->slug,
                        'price' => (float) $price,
                        'unit_name' => $unitName,
                        'thumbnail_image' => optional($product->thumbnailFile)->file_path,
                        'special_badge' => $product->special_badge,
                    ];
                }),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'total' => $products->total(),
                'per_page' => $products->perPage(),
            ],
            'showing_all_products' => $showingAllProducts,
        ]);
    }

    public function productsByStore(
        Request $request,
        $storeSlug,
        $storeId,
        $categorySlug = null,
        $subcategorySlug = null
    ) {
        $user = Auth::user();
        $role = $user ? $user->role : 'consumer';
        $showingAllProducts = false;

        $query = Product::with([
            'thumbnailFile:id,product_id,file_path,is_thumbnail',
            'mrpUnit:id,name',
            'sbusinessUnit:id,name',
            'mbusinessUnit:id,name',
        ])
            ->where('store_id', $storeId)
            ->where('status', 'published');

        if ($categorySlug) {
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        if ($subcategorySlug) {
            $query->whereHas('subcategory', function ($q) use ($subcategorySlug) {
                $q->where('slug', $subcategorySlug);
            });
        }

        if ($request->only_local && $user) {
            if ($role == 'consumer') {
                $profile = $user->consumer;
            } elseif ($role == 'small_business') {
                $profile = $user->smallBusiness;
            } elseif ($role == 'medium_business') {
                $profile = $user->mediumBusiness;
            } else {
                $profile = null;
            }

            $districtId = optional($profile)->district_id;

            if ($districtId) {
                $localQuery = clone $query;
                $localQuery->whereHas('store', function ($q) use ($districtId) {
                    $q->where('district_id', $districtId);
                });

                $localCount = $localQuery->count();

                if ($localCount > 0) {
                    $query = $localQuery;
                } else {
                    $showingAllProducts = true;
                }
            }
        }

        if ($request->sort_by == 'low-high') {
            $query->orderBy('mrp_price', 'asc');
        } elseif ($request->sort_by == 'high-low') {
            $query->orderBy('mrp_price', 'desc');
        } else {
            $query->latest('id');
        }

        $products = $query->paginate(20);

        return response()->json([
            'products' => [
                'data' => $products->map(function ($product) use ($role) {
                    if ($role == 'small_business') {
                        $price = $product->sbusiness_price;
                        $unitName = optional($product->sbusinessUnit)->name ?: 'Unit';
                    } elseif ($role == 'medium_business') {
                        $price = $product->mbusiness_price;
                        $unitName = optional($product->mbusinessUnit)->name ?: 'Unit';
                    } else {
                        $price = $product->mrp_price;
                        $unitName = optional($product->mrpUnit)->name ?: 'Unit';
                    }

                    return [
                        'id' => $product->id,
                        'title' => $product->title,
                        'slug' => $product->slug,
                        'price' => (float) $price,
                        'unit_name' => $unitName,
                        'thumbnail_image' => optional($product->thumbnailFile)->file_path,
                        'special_badge' => $product->special_badge,
                    ];
                })->toArray(),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'total' => $products->total(),
                'per_page' => $products->perPage(),
            ],
            'showing_all_products' => $showingAllProducts,
        ]);
    }

    public function productDetails($slug)
    {
        $product = Product::with([
            'category:id,name,slug',
            'subcategory:id,name,slug',
            'farmer.user:id,name',
            'storeManager.user:id,username',
            'store:id,name',
            'files:id,product_id,file_path,is_thumbnail,caption'
        ])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view('shop.product-details', compact('product'));
    }
}
