<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\HireCalculationController;
use App\Http\Controllers\QuotationController;


Route::get('/', [WelcomeController::class, 'index']);
Route::post('/calculate-hire-cost', [HireCalculationController::class, 'calculate']);
Route::post('/store-quotation', [QuotationController::class, 'store']);
Route::post('/download-quotation-pdf', [QuotationController::class, 'downloadPDF']);
Route::post('/confirm-quotation', [\App\Http\Controllers\QuotationController::class, 'confirmQuotation']);


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::get('/specialhire', function () {
    return view('specialhire');
});
