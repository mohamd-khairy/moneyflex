<?php

use App\Http\Controllers\Api\V1\CustomerController;
use App\Http\Controllers\Api\V1\CustomerServiceController;
use App\Http\Controllers\Api\V1\ServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Routes here are prefixed with "api" and use the "api" middleware group.
| Version each breaking change with a new group so existing clients keep
| working against the version they were built for.
|
| Every route below is covered by HTTP Basic Authentication, which is applied
| to the whole "api" middleware group in bootstrap/app.php.
|
*/

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::apiResource('customers', CustomerController::class)
        ->where(['customer' => '[0-9]+']);

    // Services of one customer; ownership comes from the URL.
    Route::get('customers/{customer}/services', [CustomerServiceController::class, 'index'])
        ->whereNumber('customer')
        ->name('customers.services.index');
    Route::post('customers/{customer}/services', [CustomerServiceController::class, 'store'])
        ->whereNumber('customer')
        ->name('customers.services.store');

    Route::apiResource('services', ServiceController::class)
        ->where(['service' => '[0-9]+']);
});
