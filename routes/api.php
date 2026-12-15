<?php

use App\Http\Controllers\Api\MobileAppController;
use App\Http\Middleware\MobileApiCors;
use Illuminate\Support\Facades\Route;

Route::middleware([MobileApiCors::class])->prefix('v1')->group(function () {
    Route::get('/restaurant', [MobileAppController::class, 'restaurant']);
    Route::get('/home', [MobileAppController::class, 'home']);
    Route::get('/products', [MobileAppController::class, 'products']);
    Route::get('/products/{id}', [MobileAppController::class, 'product']);
    Route::get('/cities', [MobileAppController::class, 'cities']);
    Route::get('/areas/{cityId}', [MobileAppController::class, 'areas']);
    Route::get('/delivery-fee/{areaId}', [MobileAppController::class, 'deliveryFee']);
    Route::get('/branches', [MobileAppController::class, 'branches']);
    Route::post('/orders', [MobileAppController::class, 'placeOrder']);
    Route::get('/orders/track/{orderId}', [MobileAppController::class, 'trackOrder']);
});
