<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    use App\Http\Controllers\API\AuthController;
    use App\Http\Controllers\API\PostController as ApiPostController;
    use App\Http\Controllers\API\ProfileController as ApiProfileController;
    use App\Http\Controllers\API\CommentController as ApiCommentController;

    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);

    Route::apiResource('posts', ApiPostController::class);
    Route::apiResource('profiles', ApiProfileController::class)->only(['show']);
    Route::post('posts/{post}/comments', [ApiCommentController::class, 'store']);
    Route::post('posts/{post}/like', [ApiPostController::class, 'like']);
    Route::post('profiles/{profile}/follow', [ApiProfileController::class, 'follow']);
    Route::get('search/posts', [\App\Http\Controllers\API\SearchController::class, 'search']);
    Route::get('trending/posts', [\App\Http\Controllers\API\TrendingController::class, 'index']);
});
