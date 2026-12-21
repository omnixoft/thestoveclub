<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\RestaurantBannerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\RestaurantAreaController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\BranchdashboardsController;
use App\Http\Controllers\RestaurantDashboardController;
use App\Http\Controllers\RevenueController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RiderController;
use App\Http\Controllers\RiderDashboardController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\StaffController;

use App\Http\Controllers\MetaConversionsController;


// POS Routes

Route::get('/fix-config', function() {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    return "Cache Cleared!";
});
Route::prefix('orders/pos')->group(function () {
    

    // Main POS View & AJAX Filtering (GET)
Route::get('', [PosController::class, 'index'])->name('orders.pos.index');
Route::get('/pos/products-data', [PosController::class, 'getProductsData'])->name('orders.pos.data');
// Route::get('/get-subcategories', [PosController::class, 'getSubcategories'])->name('orders.pos.subcategories');

    // Store Order from POS (POST)
    // Route::post('/store', [PosController::class, 'store'])->name('orders.pos.store');

    // Optional: Get subcategories based on category selection
    Route::get('/subcategories/{category_id}', [PosController::class, 'getSubcategories']);
});
Route::get('/get-products', [PosController::class, 'getProducts'])->name('orders.pos.getProducts');
// Route::get('/', function () {
//     return view('welcome');
// });

// Route::middleware(['web', 'detect.restaurant'])->group(function () {
    
//     // Ab user abc.com kholega toh seedha ye route chalega
//     Route::get('/', [RestaurantController::class, 'domain'])->name('restaurant.home');
    
//     Route::get('/checkout', [CartController::class, 'checkout'])->name('restaurant.checkout');
//     Route::post('/order-place', [CartController::class, 'placeOrder'])->name('restaurant.order.place');

//     Route::get('/Customer/login', [CustomerController::class, 'loginpage'])->name('restaurant.customer.login');
//     Route::get('/Customer/register', [CustomerController::class, 'registerpage'])->name('restaurant.customer.register');
// });
// Route::prefix('Teamuran/{domain}')->group(function () {
    
    Route::get('/', [RestaurantController::class, 'domain'])->name('restaurant.home');
    Route::get('/menu', [RestaurantController::class, 'menu'])->name('restaurant.menu');
    Route::get('/about', [RestaurantController::class, 'about'])->name('restaurant.about');
    Route::get('/contact', [RestaurantController::class, 'contact'])->name('restaurant.contact');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('restaurant.checkout');
    Route::post('/order-place', [CartController::class, 'placeOrder'])->name('restaurant.order.place');

    // Customer Login & Register Routes (Fixed method names and spelling)
    Route::get('/Customer/login', [CustomerController::class, 'loginpage'])->name('restaurant.customer.login');
    Route::get('/Customer/register', [CustomerController::class, 'registerpage'])->name('restaurant.customer.register');
// });

Route::middleware('auth')->group(function () {
    Route::get('/integrations', function() {
        return view('restourent.integration.index');
    })->name('view.integrations');
    Route::post('/update-integrations', [RestaurantController::class, 'updateIntegrations'])->name('update.integrations');

    Route::get('/orders', [OrderController::class, 'index'])->name('order.home');
    Route::POST('orders/pos/store', [OrderController::class, 'storePOSOrder'])->name('orders.pos.store');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('order.create');
    Route::get('/orders/{id}/print-data', [App\Http\Controllers\OrderController::class, 'getPrintData'])->name('orders.print-data');

    Route::get('/Product',[ProductController::class,'index'])->name('Product.home');
    Route::get('/Product/create',[ProductController::class,'create'])->name('Product.create');
    Route::get('/Product/delete/{id}', [ProductController::class, 'delete'])->name('delete.Product');
    Route::post('/Product/store',[ProductController::class,'store'])->name("store.Product");
    Route::get('/restaurant/product/{id}/edit', [ProductController::class, 'edit'])->name('edit.Product');

    Route::get('/Categories',[CategoryController::class,'index'])->name('Category.home');
    Route::get('/Category/delete/{id}', [CategoryController::class, 'delete'])->name('delete.Category');
    Route::post('/Category/store',[CategoryController::class,'store'])->name("store.Category");
    Route::post('/category/update-status', [CategoryController::class, 'updateStatus'])->name('category.updateStatus');

    Route::get('/Subcategory',[SubcategoryController::class,'index'])->name('Subcategory.home');
    Route::get('/Subcategory/delete/{id}', [SubcategoryController::class, 'delete'])->name('delete.Subcategory');
    Route::post('/Subcategory/store',[SubcategoryController::class,'store'])->name("store.Subcategory");
});
Route::post('/orders/store', [OrderController::class, 'store'])->name('order.place');
Route::get('/get-subcategories/{category_id}', [SubcategoryController::class, 'getSubcategories']);








    // Route::prefix('/Pizza-Mazz-Restaurant')->group(function() {
    //     // Route::get('/Dashboard', [RestaurantController::class, 'index'])->name('Restaurant.home');
    // });


Route::middleware(['auth', 'condition.dashboard'])->group(function () {



// Route::get('/dashboard', [BranchdashboardsController::class, 'admindashboard'])->name('dashboard');

Route::get('/roles',[RoleController::class,'index'])->name('Role.home');
Route::get('/Role/delete/{id}', [RoleController::class, 'delete'])->name('delete.Role');
Route::post('/Role/store',[RoleController::class,'store'])->name("store.Role");
Route::get('/role/permission/{id}', [RoleController::class,'rolePermissionPage'])->name('role.permission.page');
Route::post('/role/permission/store', [RoleController::class,'assignPermission'])->name('role.permission.assign');

Route::get('permission/', [PermissionController::class, 'index'])->name('permission.home'); // Permission list
Route::post('permission/store', [PermissionController::class, 'store'])->name('store.permission'); // Add/Edit Permission
Route::get('permission/delete/{id}', [PermissionController::class, 'delete'])->name('delete.permission'); // Delete Permission

Route::get('/User', [UserController::class, 'index'])->name('User.home');
Route::get('/User/edit/{id}', [UserController::class,'edit'])->name('User.edit');
Route::get('/User/create',[UserController::class,'create'])->name('User.create');
Route::get('/User/delete/{id}', [UserController::class, 'delete'])->name('delete.User');
Route::post('/User/stote',[UserController::class,'store'])->name("store.User");


// restaurent website banners start
Route::get('Banners/', [RestaurantBannerController::class, 'index'])->name('Banners.home');
Route::post('Banners/store', [RestaurantBannerController::class, 'store'])->name('store.Banners');
Route::get('Banners/delete/{id}', [RestaurantBannerController::class, 'delete'])->name('delete.Banners');
// riders

// restaurent website banners end

// website plan for create restaurant pages start
Route::get('/Plan', [PlanController::class, 'index'])->name('Plans.home'); // Plan list
Route::post('Plan/store', [PlanController::class, 'store'])->name('Plans.store'); // Add/Edit Plan
Route::get('Plan/delete/{id}', [PlanController::class, 'delete'])->name('Plans.delete');
// website plan for create restaurant pages end

// Subscriptions for paid restaurant start
Route::get('/Subscriptions', [SubscriptionController::class, 'index'])->name('Subscriptions.home'); // Subscriptions list
Route::post('Subscriptions/store', [SubscriptionController::class, 'store'])->name('Subscriptions.store'); // Add/Edit Subscription
Route::get('Subscriptions/delete/{id}', [SubscriptionController::class, 'delete'])->name('Subscriptions.delete'); // Delete Subscription
// Subscriptions for paid restaurant end

// Route::get('/restaurant', [RestaurantController::class, 'index'])->name('restaurant.home');

    // Route::get('/restaurant/create', [RestaurantController::class, 'create'])->name('restaurant.create');
});


Route::group(['prefix' => 'cart'], function () {
    // Product add karne ke liye
    Route::post('/add', [CartController::class, 'addToCart'])->name('cart.add');   
    // Navbar count update karne ke liye
    Route::get('/count', [CartController::class, 'getCartCount'])->name('cart.count');
    // Sidebar (Pop-up) mein data dikhane ke liye
    Route::get('/details', [CartController::class, 'getCartDetails'])->name('cart.get.details');
    // Quantity update (plus/minus) karne ke liye
    Route::post('/update-quantity', [CartController::class, 'updateQuantity'])->name('cart.update');
    // Pura cart saaf karne ke liye
    Route::post('/clear', [CartController::class, 'clearCart'])->name('cart.clear');
    
});
Route::post('/set-order-type', [App\Http\Controllers\CartController::class, 'setOrderType']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/cities', [CityController::class, 'index'])->name('index.City');
    Route::post('/cities/store', [CityController::class, 'store'])->name('store.City');
    Route::get('/cities/delete/{id}', [CityController::class, 'delete'])->name('delete.City');

    Route::get('/areas', [AreaController::class, 'index'])->name('index.Area');
    Route::post('/areas/store', [AreaController::class, 'store'])->name('store.Area');
    Route::get('/areas/delete/{id}', [AreaController::class, 'delete'])->name('delete.Area');

    Route::get('/delivery-areas', [RestaurantAreaController::class, 'index'])->name('index.RestaurantArea');
    Route::post('/delivery-areas/store', [RestaurantAreaController::class, 'store'])->name('store.RestaurantArea');
    Route::get('/delivery-areas/delete/{id}', [RestaurantAreaController::class, 'delete'])->name('delete.RestaurantArea');
    Route::post('/delivery-areas/branch-extra-fee', [RestaurantAreaController::class, 'updateBranchExtraFee'])->name('branch.extraFee');

    Route::get('/branches', [BranchController::class, 'index'])->name('index.Branch');
    Route::post('/branches/store', [BranchController::class, 'store'])->name('store.Branch');
    Route::get('/branches/delete/{id}', [BranchController::class, 'delete'])->name('delete.Branch');
    Route::post('/branches/{id}/toggle-close', [BranchController::class, 'toggleClose'])->name('branches.toggleClose');
    Route::post('/branch/update-status', [RestaurantDashboardController::class, 'updateStatus'])->name('update.user.status');
    Route::post('/restaurant/availability', [RestaurantDashboardController::class, 'updateAvailability'])->name('restaurant.availability');
    Route::get('/theme-settings', [RestaurantDashboardController::class, 'themeSettings'])->name('theme.settings');
    Route::post('/theme-settings', [RestaurantDashboardController::class, 'saveThemeSettings'])->name('theme.settings.save');
    Route::post('/printer-setup-complete', [App\Http\Controllers\BranchController::class, 'updatePrinterStatus']);
    Route::get('/printer-settings', [App\Http\Controllers\BranchController::class, 'getPrinterSettings']);
    Route::post('/printer-settings', [App\Http\Controllers\BranchController::class, 'savePrinterSettings']);
    Route::post('/product/update-status', [ProductController::class, 'updateStatus'])->name('product.updateStatus');
    Route::get('/branches/{id}', [BranchController::class, 'show'])->name('branches.show');
    Route::get('/restaurant/show/analytics/{id}', [BranchController::class, 'showRestaurant'])->name('restaurant.show.analytics');
});

Route::get('/get-areas/{city_id}', [CityController::class, 'getAreas']);
Route::get('/get-delivery-fee/{area_id}', [CityController::class, 'getDeliveryFee'])->name('get.delivery.fee');
Route::get('get-areas-by-city/{city_id}', function($city_id) {
    return \App\Models\Area::where('city_id', $city_id)->get();
});




//   Route::get('/restaurant/delivery-areas', 
//         [RestaurantAreaController::class, 'index']
//     )->name('restaurant.area.index');

//     // Store / Update Delivery Area (AJAX)
//     Route::post('/restaurant/delivery-areas/store', 
//         [RestaurantAreaController::class, 'store']
//     )->name('restaurant.area.store');

//     // Delete Delivery Area
//     Route::get('/restaurant/delivery-areas/delete/{id}', 
//         [RestaurantAreaController::class, 'delete']
//     )->name('restaurant.area.delete');

//     // AJAX: Get Areas by City
//     Route::get('/ajax/areas/{cityId}', 
//         [RestaurantAreaController::class, 'getAreas']
//     )->name('ajax.city.areas');


Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->hasRole('super-admin')) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->hasRole('Restaurant')) {
        return redirect()->route('restaurant.dashboard');
    }

    if ($user->hasRole('branch')) {
        return redirect()->route('branch.dashboard');
    }

    abort(403);
})->middleware('auth')->name('dashboard');
// Only users with role 'branch' can enter
// Branch ke liye
// Admin
Route::get('/admin', function () {
    if (auth()->check() && auth()->user()->hasRole('super-admin')) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('admin.login');
})->name('admin.entry');

Route::get('/admin/login', function (\Illuminate\Http\Request $request) {
    if (auth()->check()) {
        if (auth()->user()->hasRole('super-admin')) {
            return redirect()->route('admin.dashboard');
        }
        auth()->guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
    session(['url.intended' => route('admin.dashboard')]);
    return redirect()->route('login')->with('status', 'Please sign in with your Super Admin account.');
})->name('admin.login');

Route::get('/admin/dashboard', [BranchdashboardsController::class, 'admindashboard'])
    ->middleware(['auth', 'role:super-admin'])
    ->name('admin.dashboard');

// Branch
Route::get('/dashboard/branch', [BranchdashboardsController::class, 'dashboard'])
    ->middleware(['auth', 'role:branch'])
    ->name('branch.dashboard');

// Restaurant
Route::get('/dashboard/restaurant', [RestaurantDashboardController::class, 'dashboard'])
    ->middleware(['auth', 'role:Restaurant'])
    ->name('restaurant.dashboard');

// Route::group(['middleware'=>['auth','role:branch']], function() {
  
    Route::get('tables', [TableController::class,'index'])->name('table.index');
    Route::post('tables/store', [TableController::class,'store'])->name('table.store');
    Route::get('tables/delete/{id}', [TableController::class,'delete'])->name('table.delete');
// });



// Cashier Management Routes


    //  Route::get('/dashboard/restaurant', [BranchdashboardsController::class, 'dashboard'])
    // ->middleware(['auth', 'verified', 'role:restaurant']) 
    // ->name('restaurant.dashboard');

 // web.php mein check karein
Route::post('/orders/update-status/{id}', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
Route::post('/orders/bulk-update-status', [OrderController::class, 'bulkUpdateStatus'])->name('orders.bulkUpdateStatus');


    // revenue 

Route::get('/revenue', [RevenueController::class, 'index'])->name('revenue.index');
Route::get('/revenue/data', [RevenueController::class, 'getRevenueData'])->name('revenue.data');

Route::get('/revenue/pdf', [RevenueController::class, 'downloadPDF'])->name('revenue.pdf');


// Views load karne ke liye
Route::post('/User/update', [UserController::class,'update_user'])->name('update.user');
Route::middleware(['auth'])->group(function () {
    Route::prefix('staff')->group(function () {
        Route::get('/', [StaffController::class, 'index'])->name('index.Staff');
        Route::post('/store', [StaffController::class, 'store'])->name('store.Staff');
        Route::get('/delete/{id}', [StaffController::class, 'delete'])->name('delete.Staff');
    });
});
Route::redirect('/orders/report', '/revenue')->name('revenue.report');
Route::get('/orders/Area', [RevenueController::class, 'branchAreaReporting'])->name('restaurant.area.report');
Route::get('/orders/advanced', [RevenueController::class, 'advancedReporting'])->name('advanced.report');
Route::redirect('/orders/restaurent', '/revenue')->name('restaurant.admin.report');

Route::post('/assign-rider', [OrderController::class, 'assignRider']);
Route::get('/reviews', [App\Http\Controllers\ReviewController::class, 'index'])->name('reviews.index');
    
    // Toggle Visibility (Show/Hide)
    Route::post('/reviews/toggle/{id}', [App\Http\Controllers\ReviewController::class, 'toggleVisibility'])->name('reviews.toggle');
    
    // Delete Review
    Route::get('/reviews/delete/{id}', [App\Http\Controllers\ReviewController::class, 'destroy'])->name('reviews.delete');
Route::get('/top-selling-products', [App\Http\Controllers\ReviewController::class, 'topProducts'])->name('admin.top_products');
Route::get('/abandoned_carts', [App\Http\Controllers\ReviewController::class, 'showAbandonedCarts'])->name('admin.abandoned_carts');
Route::get('/admin/get-order-count', [BranchdashboardsController::class, 'getOrderCount'])->name('admin.order.count');
 Route::get('/api/restaurant/check-new-orders', [RestaurantController::class, 'checkNewOrders'])->name('restaurant.check-new-orders');
Route::get('orders/{id}/details', [OrderController::class, 'getOrderDetails']);


Route::get('/get-all-areas-coords', [AreaController::class, 'getAllAreasCoords'])->name('get.all.areas.coords');
// Data fetch karne ke liye (AJAX)
// Route::get('/orders/get-data/{type}', [RevenueController::class, 'getOrderData'])->name('orders.get_data');



Route::post('/meta/page-view', [MetaConversionsController::class, 'pageView'])
    ->name('meta.pageview');

// Serve /public/* assets cleanly when running locally via `php artisan serve` (public/ docroot)
Route::get('/public/{path}', function (string $path) {
    $fullPath = public_path($path);
    if (!is_file($fullPath)) {
        abort(404);
    }
    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
    $mimeMap = [
        'css'   => 'text/css; charset=UTF-8',
        'js'    => 'application/javascript; charset=UTF-8',
        'json'  => 'application/json',
        'svg'   => 'image/svg+xml',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'webp'  => 'image/webp',
        'gif'   => 'image/gif',
        'woff2' => 'font/woff2',
        'woff'  => 'font/woff',
        'ttf'   => 'font/ttf',
        'mp3'   => 'audio/mpeg',
    ];
    $headers = isset($mimeMap[$ext]) ? ['Content-Type' => $mimeMap[$ext]] : [];
    return response()->file($fullPath, $headers);
})->where('path', '.*');

require __DIR__.'/auth.php';
