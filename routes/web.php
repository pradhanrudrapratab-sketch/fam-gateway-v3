<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApiKeyController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\PaymentPageController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\InternalSchedulerController;

Route::get('/', [LandingPageController::class, 'show'])->name('home');

Route::post('/internal/scheduler', [InternalSchedulerController::class, 'run'])->middleware('throttle:internal-scheduler')->name('internal.scheduler');

Route::get('/healthz', function () {
    try {
        \Illuminate\Support\Facades\DB::connection()->select('select 1');
        return response()->json([
            'status' => 'ok',
            'environment' => app()->environment(),
            'timestamp' => now()->toIso8601String(),
        ]);
    } catch (\Throwable $e) {
        report($e);
        return response()->json(['status' => 'error'], 503);
    }
})->name('healthz');


Route::get('/plans', function () {
    return view('plans');
})->name('plans');

Route::get('/terms', function () {
    return view('terms');
})->name('terms');

Route::get('/privacy', function () {
    return view('privacy');
})->name('privacy');

Route::get('/pay/{order_id}', [PaymentPageController::class, 'show'])->name('pay.show');
Route::get('/redirect/{publicToken}', [\App\Http\Controllers\RedirectController::class, '__invoke'])->name('payment.redirect');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'gateway.access'])->name('dashboard');

Route::middleware(['auth', 'gateway.access'])->group(function () {
    Route::get('/transactions', [\App\Http\Controllers\TransactionController::class, 'index'])->name('transactions');
    Route::get('/payment-links', [\App\Http\Controllers\PaymentLinkController::class, 'index'])->name('payment-links');
    Route::post('/payment-links', [\App\Http\Controllers\PaymentLinkController::class, 'store'])->name('payment-links.store');
    Route::post('/payment-links/{paymentLink}/toggle', [\App\Http\Controllers\PaymentLinkController::class, 'toggle'])->name('payment-links.toggle');
    Route::delete('/payment-links/{paymentLink}', [\App\Http\Controllers\PaymentLinkController::class, 'destroy'])->name('payment-links.destroy');
    
    Route::get('/api-keys', function (Illuminate\Http\Request $request) { 
        $apiUser = \App\Models\ApiUser::where('user_id', $request->user()->id)->first();
        return view('api-keys', compact('apiUser')); 
    })->name('api-keys');

    Route::post('/api-keys/revoke', function (Illuminate\Http\Request $request) {
        $apiUser = \App\Models\ApiUser::where('user_id', $request->user()->id)->first();
        if ($apiUser) {
            $apiUser->api_key = 'FAM_LIVE_sk_' . \Illuminate\Support\Str::random(32);
            $apiUser->save();
            return back()->with('success', 'API Key has been successfully revoked and a new one has been generated.');
        }
        return back()->with('error', 'No active API integration found.');
    })->name('api-keys.revoke');
    
    Route::get('/integrations', [ApiKeyController::class, 'index'])->name('integrations');
    Route::post('/integrations', [ApiKeyController::class, 'store'])->name('integrations.store');
    Route::delete('/integrations', [ApiKeyController::class, 'destroy'])->name('integrations.destroy');
    
    Route::get('/webhooks', [WebhookController::class, 'index'])->name('webhooks');
    Route::post('/webhooks', [WebhookController::class, 'store'])->middleware('throttle:webhook-write')->name('webhooks.store');
    Route::post('/webhooks/{webhook}/toggle', [WebhookController::class, 'toggle'])->name('webhooks.toggle');
    Route::delete('/webhooks/{webhook}', [WebhookController::class, 'destroy'])->name('webhooks.destroy');
    Route::get('/documentation', function () { return view('documentation'); })->name('documentation');
});

Route::middleware('auth')->group(function () {
    Route::get('/subscription', [\App\Http\Controllers\SubscriptionController::class, 'index'])->name('subscription');
    Route::post('/subscription/create', [\App\Http\Controllers\SubscriptionController::class, 'create'])->middleware('throttle:subscription')->name('subscription.create');
    Route::post('/subscription/verify', [\App\Http\Controllers\SubscriptionController::class, 'verify'])->middleware('throttle:subscription')->name('subscription.verify');

    // Settings & Admin. Keep /profile aliases for Breeze-compatible links and
    // existing clients while /settings remains the primary UI path.
    Route::get('/settings', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/settings', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/settings', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.legacy.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.legacy.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.legacy.destroy');
    
    // Super Admin Routes
    Route::middleware([\App\Http\Middleware\IsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [\App\Http\Controllers\AdminController::class, 'users'])->name('users');
        Route::post('/users/{id}/toggle', [\App\Http\Controllers\AdminController::class, 'toggleUserApi'])->name('users.toggle');
        Route::delete('/users/{id}/api', [\App\Http\Controllers\AdminController::class, 'removeUserApi'])->name('users.remove_api');
        Route::post('/users/{id}/role', [\App\Http\Controllers\AdminController::class, 'toggleRole'])->name('users.role');
        Route::get('/transactions', [\App\Http\Controllers\AdminController::class, 'transactions'])->name('transactions');
        Route::get('/redirect-analytics', [\App\Http\Controllers\AdminController::class, 'redirectAnalytics'])->name('redirect-analytics');
        Route::get('/health', [\App\Http\Controllers\AdminController::class, 'health'])->name('health');
        Route::get('/landing-page', [LandingPageController::class, 'edit'])->name('landing-page');
        Route::put('/landing-page', [LandingPageController::class, 'update'])->name('landing-page.update');
    });
});

require __DIR__.'/auth.php';
