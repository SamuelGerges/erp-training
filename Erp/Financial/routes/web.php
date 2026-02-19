<?php

use Erp\Financial\App\Http\Controllers\Admin\AccountStatementController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Erp\Financial\App\Http\Controllers\Admin\AccountTreeController;
use Erp\Financial\App\Http\Controllers\Admin\VacationRequestController;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => [
            'auth:web',
            'web',
            'localeSessionRedirect',
            'localizationRedirect',
            'localeViewPath'
        ],
    ],
    function () {
        route::resource('account-tree', AccountTreeController::class)->except(['show']);

        Route::get('/vacation', fn() => 'Vacation page')->name('vacation.index');

        Route::get('/vacation', [VacationRequestController::class, 'index'])
            ->name('vacation.index');


        Route::post('/vacation', [VacationRequestController::class, 'store'])
            ->name('vacation.store');


        Route::get('/gl-journals', fn() => 'GL Journals page')->name('gl.journals.index');

        Route::get('/account-statement', [AccountStatementController::class, 'index'])
            ->name('gl.statement');
    }





);
