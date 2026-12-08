<?php

use App\Http\Controllers\Api\V1\SearchApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/parkings/search', [SearchApiController::class, 'search']);
    Route::post('/payments/initiate', [SearchApiController::class, 'initiatePayment']);
    Route::get('/bookings/{id}/payment-status', [SearchApiController::class, 'paymentStatus']);
});
