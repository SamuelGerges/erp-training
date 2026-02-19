<?php

use Illuminate\Support\Facades\Route;
use Erp\Core\App\Http\Controllers\Api\CoreController;

Route::group(
    ['middleware' => ['api', 'auth:api'], 'prefix' => 'api'],
    function () {
        Route::apiResource('core', ModuleController::class);
        // Add more API routes here
    }
);
