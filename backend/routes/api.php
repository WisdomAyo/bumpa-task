<?php

use App\Http\Controllers\Admin\AdminAchievementController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PurchaseController;
use App\Http\Controllers\Api\UserAchievementController;
use App\Http\Middleware\IsAdmin;
use App\Models\Achievement;
use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public auth routes
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->name('auth.login');
});

// Authenticated routes
Route::middleware('auth:sanctum')->group(function () {

    Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

    // Current user
    Route::get('user', fn (Request $request) => $request->user())->name('user.me');

    // Purchases
    Route::post('purchases', [PurchaseController::class, 'store'])->name('purchases.store');

    // User achievements & badge
    Route::get('users/{user}/achievements', [UserAchievementController::class, 'show'])
        ->name('users.achievements');

    // Achievements catalogue
    Route::get('achievements', fn () => \App\Http\Resources\AchievementResource::collection(
        Achievement::with('badge')->get()
    ))->name('achievements.index');

    // Badges catalogue
    Route::get('badges', fn () => \App\Http\Resources\BadgeResource::collection(
        Badge::orderBy('min_achievements')->get()
    ))->name('badges.index');

    // Admin-only routes
    Route::middleware(IsAdmin::class)->prefix('admin')->group(function () {
        Route::get('users/achievements', [AdminAchievementController::class, 'index'])
            ->name('admin.users.achievements');
    });
});
