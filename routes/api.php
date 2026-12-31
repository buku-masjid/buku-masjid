<?php

use App\Http\Controllers\Api\BankAccountController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\MasjidProfileController;
use App\Http\Controllers\Api\PublicShalatTimeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public Routes
Route::get('schedules', 'Api\PublicScheduleController@index')->name('api.schedules.index');
Route::get('masjid_profile', [MasjidProfileController::class, 'show'])->name('api.masjid_profile.show');

// Authentication Routes...
Route::post('login', 'Api\Auth\LoginController@login')->name('api.login');

Route::group(['middleware' => 'auth:api', 'as' => 'api.', 'namespace' => 'Api'], function () {
    /*
     * Authentication Endpoints
     */
    Route::post('logout', 'Auth\LoginController@logout')->name('logout');

    /*
     * User Profile Endpoint
     */
    Route::get('user', 'Auth\ProfileController@show')->name('user');

    /*
     * Transctions Endpoints
     */
    Route::apiResource('transactions', 'TransactionsController');

    /*
     * Transaction Attachments Endpoints
     */
    Route::apiResource('transactions.files', 'Transactions\FileController')
        ->only(['index', 'store', 'update', 'destroy'])
        ->names('transactions.files');

    /*
     * Categories Endpoints
     */
    Route::resource('categories', 'CategoriesController')->names('categories');

    /*
     * Books Endpoints
     */
    Route::apiResource('books', 'BookController')->names('books');
});

// Authentication with sessions, specifically for AJAX from Blade.
Route::group(['middleware' => ['auth', 'web'], 'as' => 'api.'], function () {
    /*
     * Masjid Profile Endpoints
     */
    Route::post('masjid_profile/upload_logo', [MasjidProfileController::class, 'updateLogo'])->name('masjid_profile.upload_logo');
    Route::post('masjid_profile/upload_photo', [MasjidProfileController::class, 'updatePhoto'])->name('masjid_profile.upload_photo');

    /*
     * Upload QRIS for Bank Account Endpoint
     */
    Route::post('bank_account/{bank_account}/qris_image', [BankAccountController::class, 'updateQrisImage'])->name('bank_account.qris_image');

    Route::post('books/{book}/upload_poster_image', [BookController::class, 'updatePosterImage'])->name('books.upload_poster_image');
    Route::post('books/{book}/upload_thumbnail_image', [BookController::class, 'updateThumbnailImage'])->name('books.upload_thumbnail_image');
});

if (config('features.shalat_time.is_active')) {
    Route::group(['as' => 'api.'], function () {
        Route::get('shalat_time', [PublicShalatTimeController::class, 'show'])
            ->name('public_shalat_time.show');
    });
}
