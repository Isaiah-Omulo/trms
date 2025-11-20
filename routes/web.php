<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OtherController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\RequestItemController;
use App\Http\Controllers\ReturnController; 
use App\Http\Controllers\RequestStatusLogController;
use App\Http\Controllers\PermissionController; 
use App\Http\Controllers\ServiceCatalogController; 
use App\Http\Controllers\AssetController; 

Route::get('/', function () {
    Log::info("Home page: ");
    if (!Auth::check()) {
        
    return redirect()->route('login-v2');
    }
    
    Log::info("The user role is: ".Auth::user()->role);
    // Check user role and redirect accordingly
    



    return redirect()->route('dashboard-v2'); // Default for other roles
});


Route::get('/login/v2',  [MainController::class, 'loginV2'])->name('login-v2');

Route::post('/login', [LoginController::class, 'login'])->name('login.post'); 

Route::get('/login/google', [LoginController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/login/google/callback', [LoginController::class, 'handleGoogleCallback']);

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/dashboard/v2', [MainController::class, 'dashboardV2'])
    ->name('dashboard-v2')
    ->middleware(['auth']); 

Route::get('/dashboard/request-volume-data/{period}', [MainController::class, 'getRequestVolumeData'])->name('dashboard.requestVolumeData') ->middleware(['auth']); 

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/login/google', [LoginController::class, 'redirectToGoogle'])->name('login.google');

Route::middleware(['auth'])->prefix('user')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('user.index');
    Route::get('/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/update', [UserController::class, 'update'])->name('user.update');
    Route::get('/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/users/{id}/delete', [UserController::class, 'destroy'])->name('user.destroy');
    Route::put('/{id}/update', [UserController::class, 'updateWithId'])->name('user.updateWithId');

});

Route::prefix('other')->middleware(['auth'])->group(function () {
    Route::get('/feedback', [OtherController::class, 'feedbackForm'])->name('other.feedback');
    Route::post('/feedback', [OtherController::class, 'submitFeedback'])->name('other.feedback.submit');
    
    Route::get('/help', [OtherController::class, 'helpPage'])->name('other.help');
    Route::get('/all', [OtherController::class, 'indexFeedback'])->name('other.feedback.index');





});



Route::middleware(['auth'])->group(function () {
    Route::resource('requests', RequestController::class);
    Route::patch('/requests/{request}/approve', [RequestController::class, 'approve'])
        ->name('requests.approve');

    Route::patch('/requests/{request}/reject', [RequestController::class, 'reject'])
        ->name('requests.reject');
});


Route::middleware(['auth'])->group(function () {
    Route::prefix('requests/{request}')->group(function () {
        Route::resource('items', RequestItemController::class)
             ->names('request-items')
             ->except(['show'])
             ->shallow();

        // Add these two new routes
        Route::patch('items/{item}/approve', [RequestItemController::class, 'approve'])->name('request-items.approve');
        Route::patch('items/{item}/reject', [RequestItemController::class, 'reject'])->name('request-items.reject');
    });
});


Route::middleware(['auth'])->group(function () {
    Route::resource('services', ServiceCatalogController::class);
});

Route::middleware(['auth'])->group(function () {
    Route::resource('request-status-logs', RequestStatusLogController::class);
});

Route::middleware(['auth'])->group(function () {
    Route::resource('returns', ReturnController::class);
    Route::patch('returns/{return}/verify', [ReturnController::class, 'verify'])->name('returns.verify');

Route::get('/returns/get-items-for-request/{request}', [ReturnController::class, 'getItemsForRequest'])->name('returns.getItems');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::get('/permissions/{user}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
    Route::put('/permissions/{user}', [PermissionController::class, 'update'])->name('permissions.update');
});


Route::get('/dashboard', [MainController::class, 'dashboardV2'])->name('dashboard')->middleware(['auth']);

// AJAX route for the chart, nested under an auth group for security
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/chart-data/request-volume/{period}', [MainController::class, 'getRequestVolumeData'])->name('dashboard.chart.volume');
    
});

Route::middleware(['auth'])->group(function () {
      Route::resource('inventory', AssetController::class)
      ->parameters(['inventory' => 'asset']);
});


Route::get('/request-items/get-available-assets/{serviceCatalog}', [RequestItemController::class, 'getAvailableAssets'])
    ->name('request-items.getAvailableAssets');