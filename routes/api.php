<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\EngagementController;
use App\Http\Controllers\Api\MobileAppController;
use App\Http\Controllers\Api\StaffAttendanceController;
use App\Http\Controllers\Api\StaffController;
use App\Http\Controllers\Api\StaffInventoryController;
use App\Http\Controllers\Api\StaffNotificationController;
use App\Http\Middleware\MobileApiCors;
use Illuminate\Support\Facades\Route;

Route::middleware([MobileApiCors::class])->prefix('v1')->group(function () {
    // Public catalogue / location data
    Route::get('/restaurant', [MobileAppController::class, 'restaurant']);
    Route::get('/home', [MobileAppController::class, 'home']);
    Route::get('/products', [MobileAppController::class, 'products']);
    Route::get('/products/{id}', [MobileAppController::class, 'product']);
    Route::get('/cities', [MobileAppController::class, 'cities']);
    Route::get('/areas/{cityId}', [MobileAppController::class, 'areas']);
    Route::get('/areas-coords', [MobileAppController::class, 'areasCoords']);
    Route::get('/delivery-fee/{areaId}', [MobileAppController::class, 'deliveryFee']);
    Route::get('/branches', [MobileAppController::class, 'branches']);
    Route::get('/reviews', [EngagementController::class, 'reviews']);

    // Guest ordering + tracking (rate limited against abuse/enumeration)
    Route::post('/orders', [MobileAppController::class, 'placeOrder'])
        ->middleware('throttle:20,1');
    Route::get('/orders', [MobileAppController::class, 'ordersByPhone'])
        ->middleware('throttle:30,1');
    Route::get('/orders/track/{orderId}', [MobileAppController::class, 'trackOrder'])
        ->middleware('throttle:60,1');
    Route::post('/reviews', [EngagementController::class, 'storeReview'])
        ->middleware('throttle:10,1');
    Route::post('/abandoned-cart', [EngagementController::class, 'syncAbandonedCart'])
        ->middleware('throttle:60,1');
    Route::post('/device-token', [CustomerController::class, 'storeDeviceToken'])
        ->middleware('throttle:30,1');

    // Customer accounts (Sanctum bearer tokens)
    Route::post('/auth/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1');
    Route::post('/auth/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::patch('/auth/profile', [AuthController::class, 'updateProfile']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::get('/addresses', [CustomerController::class, 'addresses']);
        Route::post('/addresses', [CustomerController::class, 'storeAddress']);
        Route::patch('/addresses/{address}', [CustomerController::class, 'updateAddress']);
        Route::delete('/addresses/{address}', [CustomerController::class, 'deleteAddress']);

        Route::get('/my-orders', [CustomerController::class, 'myOrders']);
        Route::delete('/device-token', [CustomerController::class, 'deleteDeviceToken']);

        // Staff apps: kitchen, rider, waiter, cashier, branch, admin.
        // Same login/token; Spatie role decides scope and allowed actions.
        Route::prefix('staff')->group(function () {
            Route::get('/me', [StaffController::class, 'me']);
            Route::get('/dashboard', [StaffController::class, 'dashboard']);
            Route::get('/reports', [StaffController::class, 'reports']);
            Route::get('/orders', [StaffController::class, 'orders']);
            Route::post('/orders', [StaffController::class, 'createOrder']);
            Route::get('/orders/{id}', [StaffController::class, 'order']);
            Route::patch('/orders/{id}/status', [StaffController::class, 'updateStatus']);
            Route::post('/orders/{id}/assign-rider', [StaffController::class, 'assignRider']);
            Route::post('/orders/{id}/collect-payment', [StaffController::class, 'collectPayment']);
            Route::get('/riders', [StaffController::class, 'riders']);
            Route::post('/rider/location', [StaffController::class, 'updateRiderLocation']);
            Route::get('/tables', [StaffController::class, 'tables']);
            Route::patch('/tables/{id}/status', [StaffController::class, 'updateTableStatus']);
            Route::get('/menu', [StaffController::class, 'menu']);
            Route::patch('/products/{id}/availability', [StaffController::class, 'updateProductAvailability']);
            Route::patch('/branch/availability', [StaffController::class, 'updateBranchAvailability']);

            // Attendance & salary report
            Route::post('/attendance/check-in', [StaffAttendanceController::class, 'checkIn']);
            Route::post('/attendance/check-out', [StaffAttendanceController::class, 'checkOut']);
            Route::get('/attendance/present-now', [StaffAttendanceController::class, 'presentNow']);
            Route::get('/attendance/me', [StaffAttendanceController::class, 'myAttendance']);
            Route::get('/attendance/report', [StaffAttendanceController::class, 'report']);
            Route::patch('/attendance/{id}', [StaffAttendanceController::class, 'correct']);

            // Inventory, stock movements, recipes & budget
            Route::get('/inventory/items', [StaffInventoryController::class, 'items']);
            Route::post('/inventory/items', [StaffInventoryController::class, 'storeItem']);
            Route::get('/inventory/movements', [StaffInventoryController::class, 'movements']);
            Route::post('/inventory/movements', [StaffInventoryController::class, 'storeMovement']);
            Route::get('/inventory/recipes', [StaffInventoryController::class, 'recipes']);
            Route::post('/inventory/recipes', [StaffInventoryController::class, 'storeRecipe']);
            Route::get('/inventory/low-stock', [StaffInventoryController::class, 'lowStock']);
            Route::get('/inventory/budget', [StaffInventoryController::class, 'budget']);

            // In-app notifications
            Route::get('/notifications', [StaffNotificationController::class, 'index']);
            Route::post('/notifications/read-all', [StaffNotificationController::class, 'markAllRead']);
            Route::post('/notifications/{id}/read', [StaffNotificationController::class, 'markRead']);
        });
    });
});
