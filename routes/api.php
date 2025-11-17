<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\PostController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::post('register', [AuthController::class, 'register']);
Route::post('login',    [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| Protected Routes (Require Sanctum)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // Get authenticated user
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Auth logout
    Route::post('logout', [AuthController::class, 'logout']);

    /*
    |---------------------------------------
    | Category Routes (Soft Delete Support)
    |---------------------------------------
    */

    // Trash, Restore, Force Delete (before apiResource)
    Route::get('categories-trash', [CategoryController::class, 'trash']);
    Route::post('categories/{category}/restore', [CategoryController::class, 'restore']);
    Route::delete('categories/{category}/force-delete', [CategoryController::class, 'forceDelete']);

    // CRUD
    Route::apiResource('categories', CategoryController::class);

    /*
    |---------------------------------------
    | Post Routes
    |---------------------------------------
    */
    Route::apiResource('posts', PostController::class);

    /*
    |---------------------------------------
    | Comment Routes
    |---------------------------------------
    */
    //add Comment
    Route::post('posts/{post}/comments', [CommentController::class, 'store']);

    // delete comment
    Route::delete('comments/{comment}', [CommentController::class, 'destroy']);

    //approve comment
    Route::post('comments/{comment}/approve', [CommentController::class, 'approve']);
});
