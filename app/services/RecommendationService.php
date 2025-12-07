<?php

namespace App\Services;

use App\Models\{Product, Consumer, ProductView, Order};
use Illuminate\Support\Facades\{DB, Cache, Log, Auth};

class RecommendationService
{
  protected $userId;
  protected $consumer;
  protected $sessionId;
  protected $role;

  public function forUser($userId = null)
  {
    $this->userId = $userId;
    $this->consumer = $userId ? Consumer::where('user_id', $userId)->first() : null;
    $this->sessionId = session()->getId();
    
    // Get user role
    if ($userId) {
      $user = \App\Models\User::find($userId);
      $this->role = $user ? $user->role : 'consumer';
    } else {
      $this->role = 'consumer';
    }
    
    return $this;
  }

  protected function isBusiness()
  {
    if (!$this->userId) return false;
    $user = \App\Models\User::find($this->userId);
    return $user && in_array($user->role, ['small_business', 'medium_business']);
  }

  protected function hasActivity()
  {
    if ($this->userId) {
      return ProductView::where('user_id', $this->userId)->exists()
        || Order::where('user_id', $this->userId)->exists();
    }

    return ProductView::where('session_id', $this->sessionId)->exists();
  }

  public function getHomepageRecommendations()
  {
    if ($this->isBusiness()) {
      return [
        'show_for_you' => false,
        'for_you' => [],
        'popular_location' => [],
        'is_business' => true,
      ];
    }

    $showForYou = $this->hasActivity();

    return [
      'show_for_you' => $showForYou,
      'for_you' => $showForYou ? $this->getPersonalizedRecommendations(10) : [],
      'popular_location' => $this->getPopularInLocation(12),
      'is_business' => false,
    ];
  }

  public function getPopularInCategory($productId, $limit = 6)
  {
    $product = Product::find($productId);
    if (!$product) return collect();
    
    return Product::where('category_id', $product->category_id)
      ->where('id', '!=', $productId)
      ->where('status', 'published')
      ->where('stock', '>', 0)
      ->withCount('views')
      ->orderByDesc('views_count')
      ->orderBy('created_at', 'desc')
      ->with(['category', 'thumbnailFile', 'store', 'mrpUnit', 'sbusinessUnit', 'mbusinessUnit'])
      ->limit($limit)
      ->get()
      ->map(fn($p) => $this->formatProduct($p))
      ->values();
  }

  public function getBoughtTogether($productId, $limit = 6)
  {
    $orders = Order::whereNotNull('products')->get();

    if ($orders->isEmpty()) return collect();

    $productCounts = [];

    foreach ($orders as $order) {
      $products = is_string($order->products) ? json_decode($order->products, true) : $order->products;
      if (!is_array($products)) continue;

      $hasProduct = false;
      foreach ($products as $item) {
        if (isset($item['product_id']) && $item['product_id'] == $productId) {
          $hasProduct = true;
          break;
        }
      }

      if ($hasProduct) {
        foreach ($products as $item) {
          $pid = $item['product_id'] ?? null;
          if ($pid && $pid != $productId) {
            $productCounts[$pid] = ($productCounts[$pid] ?? 0) + 1;
          }
        }
      }
    }

    if (empty($productCounts)) return collect();

    arsort($productCounts);
    $topProductIds = array_slice(array_keys($productCounts), 0, $limit);

    return Product::whereIn('id', $topProductIds)
      ->where('status', 'published')
      ->where('stock', '>', 0)
      ->with(['category', 'thumbnailFile', 'store', 'mrpUnit', 'sbusinessUnit', 'mbusinessUnit'])
      ->get()
      ->map(fn($p) => $this->formatProduct($p))
      ->sortBy(function ($product) use ($topProductIds) {
        return array_search($product['id'], $topProductIds);
      })
      ->values();
  }

  public function getPopularInLocation($limit = 12)
  {
    $districtId = $this->consumer->district_id ?? null;

    if (!$districtId) {
      return $this->getGlobalPopular($limit);
    }

    $products = Product::whereHas('store', function ($q) use ($districtId) {
      $q->where('district_id', $districtId);
    })
      ->where('status', 'published')
      ->where('stock', '>', 0)
      ->withCount('views')
      ->orderByDesc('views_count')
      ->orderBy('created_at', 'desc')
      ->with(['category', 'thumbnailFile', 'store', 'mrpUnit', 'sbusinessUnit', 'mbusinessUnit'])
      ->limit($limit)
      ->get();

    if ($products->isEmpty()) {
      return $this->getGlobalPopular($limit);
    }

    return $products->map(function ($product) {
      $formatted = $this->formatProduct($product);
      $formatted['location_label'] = "Popular in {$this->consumer->district->name}";
      return $formatted;
    })->values();
  }

  protected function getGlobalPopular($limit = 12)
  {
    return Product::where('status', 'published')
      ->where('stock', '>', 0)
      ->withCount('views')
      ->orderByDesc('views_count')
      ->orderBy('created_at', 'desc')
      ->with(['category', 'thumbnailFile', 'store', 'mrpUnit', 'sbusinessUnit', 'mbusinessUnit'])
      ->limit($limit)
      ->get()
      ->map(function ($product) {
        $formatted = $this->formatProduct($product);
        $formatted['location_label'] = "Trending Products";
        return $formatted;
      })
      ->values();
  }

  protected function getPersonalizedRecommendations($limit = 10)
  {
    $recommendations = collect();

    if ($this->userId) {
      $viewedProducts = ProductView::where('user_id', $this->userId)
        ->orderByDesc('viewed_at')
        ->limit(10)
        ->pluck('product_id');
    } else {
      $viewedProducts = ProductView::where('session_id', $this->sessionId)
        ->orderByDesc('viewed_at')
        ->limit(10)
        ->pluck('product_id');
    }

    if ($viewedProducts->isEmpty()) {
      return collect();
    }

    foreach ($viewedProducts->take(5) as $productId) {
      $similar = $this->getPopularInCategory($productId, 3);
      $recommendations = $recommendations->merge($similar);
    }
    
    if ($this->userId) {
      $orders = Order::where('user_id', $this->userId)
        ->orderByDesc('created_at')
        ->limit(5)
        ->get();

      $orderedProductIds = [];
      foreach ($orders as $order) {
        $products = is_string($order->products) ? json_decode($order->products, true) : $order->products;
        if (!is_array($products)) continue;

        foreach ($products as $item) {
          $pid = $item['product_id'] ?? null;
          if ($pid) {
            $orderedProductIds[] = $pid;
          }
        }
      }
      $orderedProductIds = array_unique($orderedProductIds);

      foreach (array_slice($orderedProductIds, 0, 3) as $productId) {
        $bought = $this->getBoughtTogether($productId, 2);
        $recommendations = $recommendations->merge($bought);
      }

      $alreadyHave = collect($orderedProductIds)->merge($viewedProducts);
      return $recommendations
        ->unique('id')
        ->filter(function($item) use ($alreadyHave) {
          return !$alreadyHave->contains($item['id']);
        })
        ->values()
        ->take($limit);
    }

    return $recommendations
      ->unique('id')
      ->filter(function($item) use ($viewedProducts) {
        return !$viewedProducts->contains($item['id']);
      })
      ->values()
      ->take($limit);
  }

  public function trackView($productId)
  {
    try {
      ProductView::create([
        'user_id' => $this->userId,
        'product_id' => $productId,
        'session_id' => $this->userId ? null : $this->sessionId,
        'viewed_at' => now(),
      ]);
    } catch (\Exception $e) {
      Log::error('Failed to track view: ' . $e->getMessage());
    }
  }

  protected function formatProduct($product)
  {
    if ($this->role == 'small_business') {
      $price = $product->sbusiness_price;
      $unitName = optional($product->sbusinessUnit)->name ?: 'Unit';
    } elseif ($this->role == 'medium_business') {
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
      'mrp_price' => (float)$product->mrp_price,
      'sbusiness_price' => (float)$product->sbusiness_price,
      'mbusiness_price' => (float)$product->mbusiness_price,
      'price' => (float)$price,
      'unit_name' => $unitName,
      'mrpUnit' => $product->mrpUnit ? ['id' => $product->mrpUnit->id, 'name' => $product->mrpUnit->name] : null,
      'sbusinessUnit' => $product->sbusinessUnit ? ['id' => $product->sbusinessUnit->id, 'name' => $product->sbusinessUnit->name] : null,
      'mbusinessUnit' => $product->mbusinessUnit ? ['id' => $product->mbusinessUnit->id, 'name' => $product->mbusinessUnit->name] : null,
      'thumbnail_image' => optional($product->thumbnailFile)->file_path,
      'thumbnail_file' => $product->thumbnailFile ? [
        'id' => $product->thumbnailFile->id,
        'file_path' => $product->thumbnailFile->file_path,
        'is_thumbnail' => $product->thumbnailFile->is_thumbnail
      ] : null,
      'special_badge' => $product->special_badge,
      'store_manager_id' => $product->store_manager_id,
      'views_count' => $product->views_count ?? 0,
    ];
  }
}
