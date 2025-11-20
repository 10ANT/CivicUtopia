<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoutingController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Livewire\CivicFeed;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Public Welcome Page
Route::get('/', function () {
    return view('welcome');
});

// 2. Breeze Authentication Routes
require __DIR__.'/auth.php';

// 3. Protected Application Routes (Must be logged in)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // --- USER PROFILE ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- CIVIC UTOPIA MAIN FEATURES ---
      //Route::get('/feed', [CommunityController::class, 'index'])->name('feed');
     // Route::post('/feed/post', [CommunityController::class, 'storePost'])->name('post.store');
     // Route::post('/feed/vote/{postId}', [CommunityController::class, 'vote'])->name('post.vote'); // Fixed: Added Voting Route
     // Route::post('/ai/ask', [CommunityController::class, 'askAgent'])->name('ai.ask');
   Route::get('/feed', CivicFeed::class)->name('feed');
    // --- ADMIN DASHBOARD ---
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/communities', [DashboardController::class, 'storeCommunity'])->name('communities.store'); // Fixed: Added Store Route
        Route::delete('/communities/{id}', [DashboardController::class, 'deleteCommunity'])->name('communities.delete'); // Fixed: Added Delete Route
    });

    // Default Breeze Dashboard (Optional, usually redirects to feed)
    Route::get('/dashboard', function () {
        return redirect()->route('feed');
    })->name('dashboard');
});

// 4. Legacy/Template Catch-All Routes (Must be at the VERY BOTTOM)
Route::get('/home', fn() => view('index'))->name('home');
Route::get('{first}/{second}/{third}', [RoutingController::class, 'thirdLevel'])->name('third');
Route::get('{first}/{second}', [RoutingController::class, 'secondLevel'])->name('second');
// Only catch routes that do NOT start with .well-known or api
Route::get('{any}', [RoutingController::class, 'root'])
    ->where('any', '^(?!api\/|\.well-known\/).*')
    ->name('any');

    Route::get('/', App\Livewire\AdminDashboard::class)->name('dashboard'); 