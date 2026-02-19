<?php

use Illuminate\Support\Facades\Route;
use Erp\Financial\App\Http\Controllers\Api\FinancialController;

Route::group(
    ['middleware' => ['api', 'auth:api'], 'prefix' => 'api'],
    function () {
        Route::apiResource('financial', ModuleController::class);
        // Add more API routes here
    }
);
