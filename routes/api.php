<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\StaffController;
use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->name('api.v1.')->group(function () { 
    Route::controller(AuthController::class)->group(function () {

        Route::middleware(['throttle:auth',SetLocale::class])->group(function () {
            Route::post('/register', 'register')->name('register');
            Route::post('/login', 'login')->name('login');
            Route::post('/forgot-password', 'forgotPassword')->name('forgot-password');
            Route::post('/reset-password', 'resetPassword')->name('reset-password');
            Route::post('/verify-two-factor', 'verifyTwoFactor')
                ->name('verify-two-factor');
       });
        Route::middleware(['auth:sanctum',SetLocale::class])->group(function () {
            Route::post('/logout', 'logout')->name('logout');
            Route::get('/me', 'me')->name('me');
            Route::post('/update-locale', 'updateLocale')->name('update-locale');
        });
    });


    Route::controller(StaffController::class)->group(function () {
        Route::middleware(['auth:sanctum',SetLocale::class])->group(function () {
            Route::middleware('permission:manage_librarians')->group(function () {
                Route::post('/staff/addLibrarian', 'storeLibrarian')->name('staff.storeLibrarian');
            });
            
            Route::middleware('role:superadmin')->group(function () {
                Route::post('/staff/addAdmin', 'storeAdmin')->name('staff.storeAdmin');
            });
        });
    });


});
