<?php

use App\Http\Controllers\CompanyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', function (Request $request) {
        return response()->json([
            'user' => $request->user()->load('globalRole', 'currentCompany'),
        ]);
    });

    Route::get('/companies', function (Request $request) {
        return response()->json([
            'data' => $request->user()->accessibleCompanies()->get(),
        ]);
    });

    Route::post('/companies/{company}/switch', [CompanyController::class, 'switch'])
        ->name('api.companies.switch');
});
