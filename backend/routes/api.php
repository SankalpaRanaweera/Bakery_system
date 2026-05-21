<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SalespersonController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\ReportController;

// Public routes
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Salespeople
    Route::apiResource('salespeople', SalespersonController::class);

    // Items
    Route::apiResource('items', ItemController::class);

    // Assignments
    Route::get('/assignments', [AssignmentController::class, 'index']);
    Route::post('/assignments', [AssignmentController::class, 'store']);
    Route::put('/assignments/{id}', [AssignmentController::class, 'update']);
    Route::get('/assignments/salesperson/{salespersonId}/date/{date}', [AssignmentController::class, 'getDailyReport']);

    // Customers
    Route::apiResource('customers', CustomerController::class);

    // Deliveries
    Route::get('/deliveries', [DeliveryController::class, 'index']);
    Route::post('/deliveries', [DeliveryController::class, 'store']);

    // Bills
    Route::get('/bills', [BillController::class, 'index']);
    Route::post('/bills/generate', [BillController::class, 'generateBill']);
    Route::get('/bills/{id}', [BillController::class, 'show']);
    Route::put('/bills/{id}/payment', [BillController::class, 'updatePayment']);
    Route::get('/bills/{id}/print', [BillController::class, 'print']);

    // Reports
    Route::get('/reports/sales/daily', [ReportController::class, 'dailySalesReport']);
    Route::get('/reports/unpaid', [ReportController::class, 'unpaidDebtsReport']);
});