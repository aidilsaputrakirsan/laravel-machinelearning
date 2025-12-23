<?php

use App\Http\Controllers\ClassificationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home page - redirect to classification
Route::get('/', function () {
    return redirect()->route('classification.index');
});

// Classification routes
Route::prefix('classification')->name('classification.')->group(function () {
    Route::get('/', [ClassificationController::class, 'index'])->name('index');
    Route::post('/image', [ClassificationController::class, 'classifyImage'])->name('image');
    Route::post('/sentiment', [ClassificationController::class, 'analyzeSentiment'])->name('sentiment');
});

// API health check
Route::get('/api/health', [ClassificationController::class, 'healthCheck'])->name('api.health');
