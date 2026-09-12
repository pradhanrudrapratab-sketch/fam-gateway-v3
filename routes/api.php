<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Middleware\AuthenticateApiKey;
use App\Http\Middleware\EnsureGatewayAccess;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('throttle:60,1')->get('/qr', function (Request $request) {
    if (!$request->has('data')) {
        return response()->json(['error' => 'Missing data parameter'], 400);
    }

    $data = urlencode($request->query('data'));
    $url = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&ecc=H&margin=0&data={$data}";

    $image = @file_get_contents($url);
    if ($image) {
        return response($image)->header('Content-Type', 'image/png')->header('Cache-Control', 'public, max-age=86400');
    }

    return redirect($url);
});

Route::prefix('v1')->group(function () {
    Route::get('/', function () {
        return response()->json([
            'status' => 'active',
            'message' => 'FamAPI v1 is running smoothly.',
            'docs' => url('/documentation'),
        ]);
    });

    // Public status is intentionally token-scoped and read-only so the QR payment
    // page can show success/expiry without exposing merchant API credentials.
    Route::middleware('throttle:30,1')->get('/public/orders/{public_token}/status', [PaymentController::class, 'publicStatus']);

    Route::middleware([AuthenticateApiKey::class, EnsureGatewayAccess::class, 'throttle:api'])->group(function () {
        Route::post('/orders', [PaymentController::class, 'createOrder']);
        Route::middleware('throttle:api-verify')->get('/verify/{order_id}', [PaymentController::class, 'verifyOrder']);
    });
});
