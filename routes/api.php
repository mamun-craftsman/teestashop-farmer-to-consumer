<?php
use App\Services\RecommendationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/api/recommendations/homepage', function () {
    $service = new RecommendationService();
    $userId = Auth::check() ? Auth::id() : null;
    return response()->json($service->forUser($userId)->getHomepageRecommendations());
});

Route::get('/api/recommendations/product/{productId}', function ($productId) {
    $service = new RecommendationService();
    $userId = Auth::check() ? Auth::id() : null;
    $service->forUser($userId);
    
    return response()->json([
        'similar' => $service->getPopularInCategory($productId, 6),
        'bought_together' => $service->getBoughtTogether($productId, 4),
    ]);
});

Route::post('/api/recommendations/track-view', function () {
    $productId = request('product_id');
    if (!$productId) {
        return response()->json(['success' => false], 400);
    }
    
    $service = new RecommendationService();
    $userId = Auth::check() ? Auth::id() : null;
    $service->forUser($userId)->trackView($productId);
    
    return response()->json(['success' => true]);
});
