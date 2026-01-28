<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LanguageController;
use App\Http\Controllers\Api\AuthorController;
use App\Http\Controllers\Api\TranslatorController;
use App\Http\Controllers\Api\GenreController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\LikeController;
//just a test route
Route::get('/test', function () {
    return response()->json(['api' => 'ok']);
});

// Routes for Authentication (they all start wuth auth/)
Route::prefix('auth')->group(function () {
    //these two routed are public
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // these three routes can only be accessed if the session provides a token which is onlu given after login
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/logout-all', [AuthController::class, 'logoutAll']);
    });


});


///routes that only super admin can access
//'role:superadmin,admin'
Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/{post:slug}', [PostController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {

    // Comments
    Route::post('/comments', [CommentController::class, 'store']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);

    // Likes
    Route::post('/likes', [LikeController::class, 'store']);
    Route::delete('/likes/{like}', [LikeController::class, 'destroy']);
});




Route::middleware(['auth:sanctum' ])
    ->prefix('admin')
    ->group(function () {

        // Languages
        Route::post('/languages', [LanguageController::class, 'store']);
        Route::put('/languages/{language:slug}', [LanguageController::class, 'update']);
        Route::delete('/languages/{language:slug}', [LanguageController::class, 'destroy']);

        // Authors
        Route::post('/authors', [AuthorController::class, 'store']);
        Route::put('/authors/{author:slug}', [AuthorController::class, 'update']);
        Route::delete('/authors/{author:slug}', [AuthorController::class, 'destroy']);

        //Translators 
        Route::post('/translators', [TranslatorController::class, 'store']);
        Route::put('/translators/{translator:slug}', [TranslatorController::class, 'update']);
        Route::delete('/translators/{translator:slug}', [TranslatorController::class, 'destroy']);

        //Genres 
    
        Route::post('/genres', [GenreController::class, 'store']);
        Route::put('/genres/{genre:slug}', [GenreController::class, 'update']);
        Route::delete('/genres/{genre:slug}', [GenreController::class, 'destroy']);

        //Books 
        Route::post('/books', [BookController::class, 'store']);
        Route::put('/books/{book:slug}', [BookController::class, 'update']);
        Route::patch('/books/{book:slug}', [BookController::class, 'update']);
        Route::delete('/books/{book:slug}', [BookController::class, 'destroy']);

    });



//public routes for all roles to access 
Route::get('/languages', [LanguageController::class, 'index']);
Route::get('/languages/{language:slug}', [LanguageController::class, 'show']);
Route::get('/authors', [AuthorController::class, 'index']);
Route::get('/authors/{author:slug}', [AuthorController::class, 'show']);
Route::get('/translators', [TranslatorController::class, 'index']);
Route::get('/translators/{translator:slug}', [TranslatorController::class, 'show']);
Route::get('/genres', [GenreController::class, 'index']);
Route::get('/genres/{genre:slug}', [GenreController::class, 'show']);
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{book:slug}', [BookController::class, 'show']);
