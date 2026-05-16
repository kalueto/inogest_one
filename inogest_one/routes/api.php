<?php

use App\Http\Controllers\Api\MenuBadgeController;
use App\Http\Controllers\VitrineInventoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WidgetController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/menu/badges', [MenuBadgeController::class, 'index']);
    
    Route::prefix('vitrine-inventory')->group(function () {
        Route::get('/', [VitrineInventoryController::class, 'index']);
        Route::get('/{vitrineInventory}', [VitrineInventoryController::class, 'show']);
        Route::post('/transfer', [VitrineInventoryController::class, 'transferToVitrine']);
        Route::post('/bulk-transfer', [VitrineInventoryController::class, 'bulkTransfer']);
        Route::post('/sale', [VitrineInventoryController::class, 'recordSale']);
        Route::patch('/{vitrineInventory}/sale-price', [VitrineInventoryController::class, 'updateSalePrice']);
    });

    Route::prefix('dashboard')->group(function () {
        Route::get('/overview', [DashboardController::class, 'overview']);
        Route::get('/inventory-by-area', [DashboardController::class, 'inventoryByArea']);
        Route::get('/movements-trend', [DashboardController::class, 'movementsTrend']);
        Route::get('/stock-alerts', [DashboardController::class, 'stockAlerts']);
    });

    Route::prefix('reports')->group(function () {
        Route::get('/inventory', [ReportController::class, 'inventory']);
        Route::get('/movements', [ReportController::class, 'movements']);
        Route::get('/sales', [ReportController::class, 'sales']);
        Route::get('/low-stock', [ReportController::class, 'lowStock']);
    });

    Route::prefix('widgets')->group(function () {
        Route::get('/', [WidgetController::class, 'index']);
        Route::get('/{widgetKey}', [WidgetController::class, 'show']);
        Route::get('/profile/{profile}', [WidgetController::class, 'byProfile']);
        Route::get('/type/{type}', [WidgetController::class, 'byType']);
        Route::get('/critical/all', [WidgetController::class, 'critical']);
        Route::post('/{widgetKey}/invalidate', [WidgetController::class, 'invalidate']);
    });
});
