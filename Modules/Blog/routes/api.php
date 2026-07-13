<?php

use Illuminate\Support\Facades\Route;
use Modules\Blog\Http\Controllers\BlogController;

Route::prefix('v1')->group(function () {
    Route::apiResource('blogs', BlogController::class)->names('blog');
});
