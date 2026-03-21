<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\overviewController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});


Route::prefix('admin')->group(function () {
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/dashboard', [AuthController::class, 'dashboard']);

 });

Route::middleware(['admin.auth'])->prefix('admin')->group(function () {
Route::get('/overview', [overviewController::class, 'overview']);
Route::resource('categories',CategoryController::class);
Route::resource('posts', PostController::class);
Route::resource('comments', CommentController::class);

});

Route::prefix('user')->group(function () {
Route::get('/login', [FrontendController::class,'index'])->name('home');
 });

Route::get('/post/{id}', [FrontendController::class,'show'])->name('post.show');

Route::get('/', [FrontendController::class,'index'])->name('home');
Route::get('/post/{id}', [FrontendController::class,'show'])->name('post.show');

Route::get('/category', [FrontendController::class,'category'])->name('category.posts');

Route::get('/archive/{month}/{year}', [FrontendController::class,'archive'])->name('archive.posts');
Route::post('/comment/store', [CommentController::class,'store'])->name('comment.store');

Route::get('posts/{id}/comments', [CommentController::class,'show'])
        ->name('posts.comments');

Route::get('/comment/{id}/edit', [CommentController::class,'edit'])->name('comment.edit');
Route::get('/comment/{id}', [CommentController::class,'update'])->name('comment.update');

Route::post('/admin/category-ajax',[CategoryController::class,'storeAjax'])
->name('category.ajax.store');



