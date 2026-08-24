<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\FarmController;
use App\Http\Controllers\PriceIndexController;
use App\Http\Controllers\QuoteRequestController;
use App\Http\Controllers\QualityCertificateController;
use App\Http\Controllers\MinistryDashboardController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;
use App\Models\State;
use App\Models\Category;

/*
|--------------------------------------------------------------------------
| API Routes - المنصة الوطنية لتتبع وربط المنتجات الزراعية
|--------------------------------------------------------------------------
*/

// Public Metadata
Route::get('/states', function () {
    return response()->json(['success' => true, 'data' => State::with('cities')->get()]);
});

Route::get('/categories', function () {
    return response()->json(['success' => true, 'data' => Category::all()]);
});

// Authentication
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Public Market, Price Index & Map Endpoints
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/companies', [CompanyController::class, 'index']);
Route::get('/companies/{id}', [CompanyController::class, 'show']);
Route::get('/farms', [FarmController::class, 'index']);
Route::get('/farms/{id}', [FarmController::class, 'show']);
Route::get('/price-index', [PriceIndexController::class, 'index']);
Route::get('/map/locations', [MapController::class, 'index']);
Route::get('/dashboard/statistics', [MinistryDashboardController::class, 'statistics']);
Route::post('/quote-requests', [QuoteRequestController::class, 'store']);
Route::get('/reports/generate', [ReportController::class, 'generate']);
Route::get('/notifications', [NotificationController::class, 'index']);

// Protected Authenticated Routes (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Products Management
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);

    // Farms Management
    Route::post('/farms', [FarmController::class, 'store']);

    // Company Management
    Route::put('/companies/{id}', [CompanyController::class, 'update']);

    // Ministry Approvals & Governance
    Route::post('/products/{id}/approve', [ProductController::class, 'approve']);
    Route::post('/products/{id}/reject', [ProductController::class, 'reject']);
    Route::post('/price-index/reference', [PriceIndexController::class, 'updateReferencePrice']);
    Route::get('/quality-certificates', [QualityCertificateController::class, 'index']);
    Route::post('/quality-certificates/{id}/approve', [QualityCertificateController::class, 'approve']);
    Route::post('/quality-certificates/{id}/reject', [QualityCertificateController::class, 'reject']);

    // Quote Requests Workflow
    Route::get('/quote-requests', [QuoteRequestController::class, 'index']);
    Route::put('/quote-requests/{id}/respond', [QuoteRequestController::class, 'respond']);

    // Notifications
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
});
