<?php

use Illuminate\Support\Facades\Route;
use Webkul\Cloudinary\Http\Controllers\CloudinarySettingsController;
use Webkul\Cloudinary\Http\Controllers\MediaMappingController;

Route::group(['middleware' => ['admin'], 'prefix' => config('app.admin_url')], function () {
    Route::prefix('cloudinary')->group(function () {
        Route::controller(CloudinarySettingsController::class)->prefix('settings')->group(function () {
            Route::get('', 'index')->name('cloudinary.settings.index');
            Route::post('/', 'store')->name('cloudinary.settings.store');
            Route::get('form-data', 'listSettings')->name('cloudinary.settings.get');
            Route::post('test-connection', 'testConnection')->name('cloudinary.settings.test');
            Route::post('sync-media', 'syncMedia')->name('cloudinary.sync.media');
            Route::post('restore-media', 'restoreMedia')->name('cloudinary.restore.media');
            Route::get('logs', 'logs')->name('cloudinary.logs.index');
        });

        Route::controller(MediaMappingController::class)->prefix('media-mappings')->group(function () {
            Route::get('', 'index')->name('cloudinary.media-mappings.index');
            Route::get('{id}', 'show')->name('cloudinary.media-mappings.show');
            Route::delete('{id}', 'destroy')->name('cloudinary.media-mappings.destroy');
            Route::post('mass-destroy', 'massDestroy')->name('cloudinary.media-mappings.mass-destroy');
        });
    });
});
