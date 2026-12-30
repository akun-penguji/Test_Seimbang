<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Service\ServiceModuleController;
use App\Http\Controllers\Api\V1\Private\ModuleIntegrationController;
use App\Http\Controllers\Api\V1\Isb\IsbDataController;

Route::prefix('v1')->middleware(['api.exception'])->group(function () {
    Route::prefix('private')->middleware(['api_key_check'])->group(function () {
        Route::post('/module-integration', [ModuleIntegrationController::class, 'index'])->name('api.v1.private.module-integration');
    });
    
    Route::middleware(['api_access'])->group(function () {
        Route::prefix('service')->group(function () {
            Route::get('/', [ServiceModuleController::class, 'service'])->name('api.v1.service');
            Route::get('/modules', [ServiceModuleController::class, 'getModuleList'])->name('api.v1.service.modules');
        });
    });

    Route::get('/isb/{tahun}/{name}', [IsbDataController::class, 'data'])->name('api.v1.isb.data');
});
