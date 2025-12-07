<?php

use App\Http\Controllers\Admin\ConsumerController;
use App\Http\Controllers\Admin\FarmerController as AdminFarmerController;
use App\Http\Controllers\Admin\MediumBusinessController;
use App\Http\Controllers\Admin\SmallBusinessController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\agent\AgentController;
use App\Http\Controllers\Agent\AuthController as AgentAuthController;
use App\Http\Controllers\Agent\FarmerController as AgentFarmerController;
use App\Http\Controllers\Agent\ViewController as AgentViewController;
use App\Http\Controllers\CashPayController;
use App\Http\Controllers\StoreManager\AuthController as StoreManagerAuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Consumer\AuthController as ConsumerAuthController;
use App\Http\Controllers\Farmer\AuthController;
use App\Http\Controllers\Farmer\FarmerController;
use App\Http\Controllers\Farmer\ViewController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MediumBusiness\AuthController as MediumBusinessAuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SmallBusiness\AuthController as SmallBusinessAuthController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\StoreManager\ViewController as StoreManagerViewController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::controller(AuthController::class)->prefix('user')->group(function(){
    Route::get('/farmer/register', 'showRegisterForm')->name('farmers.register');
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/farmer/register', 'register')->name('farmers.store');
});
Route::controller(ViewController::class)->prefix('farmer')->middleware(['auth','role:farmer'])->group(function() {
    Route::get('/dashboard', 'index')->name('farmer.dashboard');
    Route::get('/paymet-history', 'payHistory')->name('farmer.history');
});

Route::controller(FarmerController::class)->prefix('farmer')->middleware(['auth', 'role:farmer'])->group(function() {
    Route::get('/product/create', 'createProduct')->name('farmer.product.create');
    Route::post('/product/store', 'storeProduct')->name('farmer.product.store');
    Route::get('/products', 'showProducts')->name('farmer.product.show');
    Route::get('/products/{farmerId}', 'getMyProducts');
});
Route::controller(AgentController::class)->prefix('agent')->middleware(['auth', 'role:agent'])->group(function() {
    Route::get('/products/{agentId}', 'getMyProducts');
    Route::get('/collected-products/{agentId}', 'getCollectedProducts');
    Route::get('/paid-products/{agentId}', 'getPaidProducts');
    Route::post('/product/update/{agentId}/{productId}', 'productUpdateByAgent');
    Route::get('/pay/{agentId}/{farmerId}/{productId}', 'payToFarmer');
    Route::get('/product/stage/{agentId}/{productId}/{stage}', 'changeProductStage');
    Route::post('/product/harvest-date/{agentId}/{productId}', 'changeHarvestDate');
});

Route::middleware(['auth', 'role:farmer,agent, admin'])->prefix('product')->group(function(){
    Route::delete('/delete/{role}/{id}', [ProductController::class, 'deleteProductWithFiles']);
    Route::get('/payment/history/{userId}', [CashPayController::class, 'getHistory']);
});

Route::middleware(['auth', 'role:agent'])->prefix('agent/farmer')->group(function() {
    Route::get('/fetch/{agentId}/{status}', [FarmerController::class, 'getFarmersByLocationAndStatus'])->name('fetchFarmer');
    Route::get('/index', [AgentFarmerController::class, 'showFarmer'])->name('agent.farmer.show');
    Route::post('/change/{agentId}/{farmerId}/{status}', [FarmerController::class, 'changeStatus']);
    
});

Route::controller(AgentAuthController::class)->prefix('user')->group(function(){
    Route::get('/agent/register', 'showRegisterForm')->name('agents.register');
    Route::post('/agent/register', 'register')->name('agents.store');
});

Route::controller(AgentViewController::class)->prefix('agent')->middleware(['auth','role:agent'])->group(function() {
    Route::get('/dashboard', 'index')->name('agent.dashboard');
    Route::get('/products-to-collect', 'collection')->name('agent.collection');
    Route::get('/pay-the-farmers', 'pay')->name('agent.farmer.pay');
    Route::get('/ship-to-the-store', 'shipment')->name('agent.farmer.ship');
    Route::get('/payment-history', 'payHistory')->name('agent.history');
});

Route::controller(StoreManagerAuthController::class)->prefix('user')->group(function() {
    Route::get('/store-manager/register', 'showRegisterForm')->name('storeManagers.register');
    Route::post('/store-manager/register', 'register')->name('storeManagers.store');
});
Route::controller(StoreManagerViewController::class)->prefix('store_manager')->middleware(['auth','role:store_manager'])->group(function() {
    Route::get('/dashboard', 'index')->name('store_manager.dashboard');
    Route::get('/all-products','products')->name('store-manager.product');
    Route::get('/products/{productId}/edit', 'edit')->name('store-manager.product.edit');
});

Route::middleware(['auth', 'role:store_manager,admin'])->group(function() {
    Route::get('/store-manager/{storeManagerId}/products', [ProductController::class, 'getProductForStoreManager']);
    Route::post('/store-manager/{storeManagerId}/products/{productId}/stage/{stage}', [ProductController::class, 'updateProductStage']);
    Route::post('/products/{storeManagerId}/{productId}/{status}', [ProductController::class, 'updateProductStatus']);
    Route::post('/store-manager/products/{productId}', [ProductController::class, 'publishProduct']);
});

Route::controller(SmallBusinessAuthController::class)->prefix('user')->group(function(){
    Route::get('/small-business/register', 'showRegisterForm')->name('smallBusiness.register');
    Route::post('/small-business/register', 'register')->name('smallBusiness.store');
});
Route::controller(MediumBusinessAuthController::class)->prefix('user')->group(function(){
    Route::get('/medium-business/register', 'showRegisterForm')->name('mediumBusiness.register');
    Route::post('/medium-business/register', 'register')->name('mediumBusiness.store');
});

Route::controller(ConsumerAuthController::class)->prefix('user')->group(function(){
    Route::get('/consumer/register', 'showRegisterForm')->name('consumer.register');
    Route::post('/consumer/register', 'register')->name('consumer.store');
});

Route::controller(AdminController::class)->prefix('admin')->middleware(['auth','role:admin','verified'])->group(function() {
    Route::get('/dashboard', 'index')->name('admin.dashboard');
    Route::get('/all-agents', 'agents')->name('admin.agents');
    Route::get('/product-manager', 'productView')->name('admin.products');
    Route::get('/products/{id}/edit', 'editProduct');
    Route::get('/products', 'getProducts');
    Route::post('/products/{productId}/status', 'updateProductStatus');
    Route::post('/products/{productId}/stage', 'updateProductStage');

});
Route::prefix('admin/farmers')->name('farmers.')->middleware(['auth', 'role:admin'])->group(function () {
    
    Route::get('/', [AdminFarmerController::class, 'index'])->name('index');
    Route::get('/all', [AdminFarmerController::class, 'showFarmers'])->name('view');
    Route::post('{farmer}/status', [AdminFarmerController::class, 'updateStatus'])->name('status.update');
    Route::delete('{farmer}', [AdminFarmerController::class, 'destroy'])->name('destroy');

});

Route::prefix('admin/store-managers')->name('storeManagers.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminStoreController::class, 'index'])->name('index');
    Route::get('/all', [AdminStoreController::class, 'showStoreManagers'])->name('view');
    Route::post('{storeManager}/status', [AdminStoreController::class, 'updateStatus'])->name('status.update');
    Route::post('{storeManager}/assign-store', [AdminStoreController::class, 'assignStore'])->name('assign.store');
    Route::delete('{storeManager}', [AdminStoreController::class, 'destroy'])->name('destroy');
});

Route::prefix('admin')->middleware(['auth', 'role:admin', 'verified'])->group(function(){
    Route::get('/agents', [AgentController::class, 'getAgents']);
    Route::post('/agent/assign/{agentId}/{type}', [AgentController::class, 'assignUser']);
    Route::post('agent/status/{id}/{status}', [AgentController::class, 'updateStatus']);
    
});


Route::prefix('admin/category')->middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/all', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/json', [CategoryController::class, 'allCategoriesJson']);
    Route::get('/partials/{mode}', [CategoryController::class, 'partials']);
    Route::post('/{mode}', [CategoryController::class, 'store']);
    Route::post('/{mode}/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/{mode}/{id}', [CategoryController::class, 'destroy']);
});

Route::prefix('admin/store')->middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/', [StoreController::class, 'index'])->name('store.index');
    Route::post('/', [StoreController::class, 'store']);
    Route::get('/create', [StoreController::class, 'create'])->name('store.create');
    Route::get('/{id}/edit', [StoreController::class, 'edit'])->name('store.edit');
    Route::post('/{id}', [StoreController::class, 'update']);
    Route::delete('/{id}', [StoreController::class, 'destroy']);
    Route::get('/partials/list', [StoreController::class, 'partials']);

});

Route::prefix('admin/small-businesses')->middleware(['auth', 'role:admin'])->group(function(){
    Route::get('/', [SmallBusinessController::class, 'getSmallBusinesses']);
    Route::get('/all', [SmallBusinessController::class, 'showSmallBusiness'])->name('admin.smallBusiness.view');
    Route::post('/{id}/status', [SmallBusinessController::class, 'updateStatus']);
    Route::delete('/{id}/delete', [SmallBusinessController::class, 'deleteSmallBusiness']);

});

Route::prefix('admin/medium-businesses')->middleware(['auth', 'role:admin'])->group(function(){
    Route::get('/', [MediumBusinessController::class, 'getMediumBusinesses']);
    Route::get('/all', [MediumBusinessController::class, 'showMediumBusiness'])->name('admin.mediumBusiness.view');
    Route::post('/{id}/status', [MediumBusinessController::class, 'updateStatus']);
    Route::delete('/{id}/delete', [MediumBusinessController::class, 'deleteMediumBusiness']);

});
Route::prefix('admin/consumers')->middleware(['auth', 'role:admin'])->group(function(){
    Route::get('/', [ConsumerController::class, 'getConsumers']);
    Route::get('/all', [ConsumerController::class, 'showConsumer'])->name('admin.consumer.view');
    Route::post('/{id}/status', [ConsumerController::class, 'updateStatus']);
    Route::delete('/{id}/delete', [ConsumerController::class, 'deleteConsumer']);

});

Route::controller(SiteController::class)->group(function() {
    Route::get('/shop', 'viewShop')->name('shop.view');
    Route::get('/shop/{categorySlug}', 'viewShop');
    Route::get('/shop/{categorySlug}/{subcategorySlug}', 'viewShop');
    Route::get('/shop/{storeSlug}/{storeId}/{categorySlug?}/{subSlug?}','viewShop');
    Route::get('/checkout', 'viewCheckout');
    Route::get('/find-all-our-stores','viewStore')->name('store.view');
    Route::get('/', 'home')->name('home');

});

Route::controller(SiteController::class)->middleware(['auth','role:admin,agent,store_manager'])->group(function() {
    Route::get('/admin/dashboard', 'viewAdmin')->name('admin.dashboard');
    Route::get('/store-manager/dashboard', 'viewStoreManager')->name('storemanager.dashboard');
    Route::get('/agent/dashboard', 'viewAgent')->name('agent.dashboard');
});

Route::controller(UserController::class)->middleware(['auth', 'role:consumer,small_business,medium_business'])->prefix('user')->group(function() {
    Route::get('/{userName}', 'viewProfile')->name('userDashboard');
    Route::get('/api/profile', 'getProfile');
    Route::post('/api/profile/update', 'updateProfile');
    Route::get('/api/profile/current-orders', 'getCurrentOrders');
    Route::get('/api/profile/history', 'getOrderHistory');
    Route::post('/api/profile/{OrderId}/cancel', 'cancelOrder');
    
});

Route::controller(CheckoutController::class)->middleware(['auth', 'role:consumer,small_business,medium_business'])->group(function() {
    Route::post('/checkout/confirm', 'confirm');
    
});


//api
Route::controller(LocationController::class)->prefix('api')->group(function() {
    Route::get('/divisions','getAllDivisions');
    Route::get('/districts/{divisionId}', 'getDistricts');
    Route::get('/subdistricts/{ditrictId}', 'getSubdistricts');
    Route::get('/unions/{upazilaId}', 'getUnions');
});
Route::prefix('api')->group(function() {
    Route::get('/shop-categories', [CategoryController::class, 'shopCategoriesJson']);
    Route::get('/shop-categories/{slug}/subcategories', [CategoryController::class, 'subcategoriesByCategory']);
    Route::get('/products', [ShopController::class, 'allProducts']);
    Route::get('/products/{categorySlug}', [ShopController::class, 'productsByCategory']);
    Route::get('/products/{categorySlug}/{subcategorySlug}', [ShopController::class, 'productsBySubcategory']);
    Route::get('/products/store/{storeName}/{storeId}', [ShopController::class, 'productsByStore']);
    Route::get('/stores', [StoreController::class, 'getStore']);
});

Route::get('api/categories/json', [CategoryController::class, 'allCategoriesJson']);
Route::get('api/subcategories/json', [CategoryController::class, 'allSubcategoriesJson']);
Route::get('api/units/json', [CategoryController::class, 'allUnitsJson']);




Route::controller(OrderController::class)->middleware(['auth', 'role:admin,store_manager'])->group(function(){
    Route::get('/admin/orders', 'index')->name('admin.orders.index');
    Route::get('/store-manager/orders/all', 'viewOrderStoreManager')->name('storemanager.order.show');
    Route::get('/admin/orders/all', 'viewOrderAdmin')->name('admin.order.show');
    Route::post('/admin/orders/{id}/status', 'updateStatus')->name('admin.orders.updateStatus');
    
    Route::delete('/admin/orders/{id}', 'delete')->name('admin.orders.delete');
    
});

Route::get('/product/{slug}', [ShopController::class, 'productDetails'])->name('product.details');

require __DIR__.'/auth.php';
require __DIR__.'/api.php';
