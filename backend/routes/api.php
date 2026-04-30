<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\VendorController;
use App\Http\Controllers\API\ChecklistController;
use App\Http\Controllers\API\DeliveryController;
use App\Http\Controllers\API\InvoiceController;
use App\Http\Controllers\API\PaymentController;
use App\Http\Controllers\API\ReportController;

// Public routes
Route::prefix('v1')->group(function () {
    // Authentication
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
    });

    // Protected routes (require authentication)
    Route::middleware('auth:sanctum')->group(function () {
        // Auth endpoints
        Route::prefix('auth')->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('me', [AuthController::class, 'me']);
            Route::post('refresh-token', [AuthController::class, 'refreshToken']);
            Route::post('password-reset-request', [AuthController::class, 'requestPasswordReset']);
        });

        // Users
        Route::apiResource('users', UserController::class);
        Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive']);

        // Categories
        Route::apiResource('categories', CategoryController::class, ['except' => ['destroy']]);

        // Vendors
        Route::apiResource('vendors', VendorController::class, ['except' => ['destroy']]);

        // Products
        Route::apiResource('products', ProductController::class, ['except' => ['destroy']]);
        Route::get('products/low-stock', [ProductController::class, 'lowStock']);
        Route::get('products/search', [ProductController::class, 'search']);

        // Daily Checklists
        Route::prefix('checklists')->group(function () {
            Route::get('', [ChecklistController::class, 'index']);
            Route::post('', [ChecklistController::class, 'store']);
            Route::get('{checklist}', [ChecklistController::class, 'show']);
            Route::patch('{checklist}', [ChecklistController::class, 'update']);
            Route::post('{checklist}/complete', [ChecklistController::class, 'complete']);
            Route::post('{checklist}/stats', [ChecklistController::class, 'stats']);
            Route::patch('items/{itemId}', [ChecklistController::class, 'updateItem']);
        });

        // Deliveries
        Route::apiResource('deliveries', DeliveryController::class);
        Route::get('deliveries/pending', [DeliveryController::class, 'pending']);
        Route::patch('deliveries/{delivery}/status', [DeliveryController::class, 'updateStatus']);

        // Invoices
        Route::prefix('invoices')->group(function () {
            Route::get('', [InvoiceController::class, 'index']);
            Route::post('generate-from-checklist', [InvoiceController::class, 'generateFromChecklist']);
            Route::get('{invoice}', [InvoiceController::class, 'show']);
            Route::post('{invoice}/issue', [InvoiceController::class, 'issue']);
            Route::post('{invoice}/cancel', [InvoiceController::class, 'cancel']);
            Route::get('unpaid', [InvoiceController::class, 'unpaid']);
        });

        // Payments
        Route::prefix('payments')->group(function () {
            Route::get('', [PaymentController::class, 'index']);
            Route::post('', [PaymentController::class, 'store']);
            Route::post('{payment}/complete', [PaymentController::class, 'complete']);
            Route::get('invoice/{invoiceId}', [PaymentController::class, 'getInvoicePayments']);
        });

        // Reports
        Route::prefix('reports')->group(function () {
            Route::get('sales', [ReportController::class, 'sales']);
            Route::get('stock', [ReportController::class, 'stock']);
            Route::get('delivery-performance', [ReportController::class, 'deliveryPerformance']);
            Route::get('user-activity', [ReportController::class, 'userActivity']);
            Route::get('financial', [ReportController::class, 'financial']);
        });
    });
});
