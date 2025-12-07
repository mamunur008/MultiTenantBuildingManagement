<?php

use App\Http\Controllers\Admin\HouseOwnerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Owner\FlatController;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\BillCategoryController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\Owner\BuildingController;


Route::post('auth/login', 'App\Http\Controllers\AuthController@login');
Route::post('/register', [AuthController::class, 'register']);

// Route::middleware(['auth:sanctum', 'role:Admin|Owner'])->group
Route::middleware(['auth:api', 'role:admin|owner'])->group(function () {

    Route::apiResource('owners', HouseOwnerController::class);
    Route::apiResource('flats', FlatController::class);

    Route::post('/logout', [AuthController::class, 'logout']);

    // Admin
    Route::apiResource('users', UserController::class);
    Route::get('all-users', [UserController::class, 'getAllUserForDropdown']);
    Route::get('all-flats', [FlatController::class, 'flatForDropdown']);
    // 

    // Tenants
    Route::apiResource('tenants', TenantController::class);

    Route::apiResource('buildings', BuildingController::class);

    // Owner: Categories + Bills
    Route::apiResource('bill-categories', BillCategoryController::class);
    Route::apiResource('bills', \App\Http\Controllers\Owner\BillController::class);

});

/*
Route::middleware('role:Admin|Owner')->group(function () {
    Route::apiResource('flats', FlatController::class);
});
*/
/*
Route::middleware(['auth:api', 'role:admin'])->group(function () {
    Route::apiResource('owners', HouseOwnerController::class);
});

Route::middleware(['auth:api', 'role:owner'])->group(function () {
    Route::apiResource('flats', FlatController::class);
}); */

/*
Route::middleware(['auth:api'])->group(function () {

    Route::middleware('can:manageOwners')->group(function () {
        Route::apiResource('owners', 'App\Http\Controllers\Admin\HouseOwnerController');
        Route::apiResource('tenants', 'App\Http\Controllers\Admin\TenantController');
    });

    Route::middleware('role:owner')->group(function () {
        Route::apiResource('flats', 'App\Http\Controllers\Owner\FlatController');
        Route::apiResource('bill-categories', 'App\Http\Controllers\Owner\BillCategoryController');
        Route::apiResource('bills', 'App\Http\Controllers\Owner\BillController');
        Route::post('bills/{bill}/pay', 'App\Http\Controllers\Owner\BillController@pay');
    });
});
*/
