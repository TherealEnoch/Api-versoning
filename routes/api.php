<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\PaymentController as V1Payment;
use App\Http\Controllers\Api\V2\PaymentController as V2Payment;

// V1 Routes
Route::prefix('v1')->group(function () {
    Route::post('/pay', [V1Payment::class, 'initialize']);
    Route::get('/verify/{reference}', [V1Payment::class, 'verify']);
});

// V2 Routes
Route::prefix('v2')->group(function () {
    Route::post('/payments/initiate', [V2Payment::class, 'initialize']);
    Route::get('/payments/{reference}', [V2Payment::class, 'verify']);
});
?>