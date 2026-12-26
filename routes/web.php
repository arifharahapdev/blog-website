<?php

use Illuminate\Support\Facades\Route;
use App\Http\controllers\UserController;
use App\Http\controllers\BlogController;
use App\Http\controllers\AuthController;
use App\Http\controllers\CategoryController;
use App\Http\controllers\CarouselController;
use App\Http\controllers\UserviewController;
use App\Http\controllers\BloguserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

require __DIR__ . '/admin.php';
require __DIR__ . '/user.php';

// // Beranda
// Route::get('/',[UserviewController::class,'index'])->name('beranda-user');
// Route::get('/blog/{slug}',[UserviewController::class,'blog'])->name('blog-user');
// Route::get('/search',[UserviewController::class,'search'])->name('searcher-user');
// Route::get('/kategori/{name}',[UserviewController::class,'kategori'])->name('kategori-user');
// Route::get('/tag/{tag}',[UserviewController::class,'tag'])->name('tag-user');
// Route::post('/autocomplete-search',[UserviewController::class,'autocompleteSearch'])->name('autocomplete-search');
// Route::get('/profile/{id}', [UserviewController::class, 'profile'])->name('profile-user');
// Route::get('/edit-profile/{id}', [UserviewController::class, 'editprofile'])->name('profile-user-edit');
// Route::put('/update-profile/{id}', [UserviewController::class, 'updateprofile'])->name('profile-user-update');
// Route::post('/comments', [UserviewController::class, 'commentstore'])->name('comment-user')->middleware('auth');
// Route::put('/edit-comments/{id}', [UserviewController::class, 'commentedit'])->name('edit-comment-user')->middleware('auth');
// Route::get('/delete-comments/{id}', [UserviewController::class, 'commentdelete'])->name('delete-comment-user')->middleware('auth');


// Route::get('/upload-blog', [UserviewController::class, 'upload'])->name('upload-blog')->middleware('auth');
// Route::post('/store-blog', [UserviewController::class, 'store'])->name('store-blog-user')->middleware('auth');
// Route::get('/edit-blog/{slug}', [UserviewController::class, 'edit'])->name('edit-blog-user')->middleware('auth');
// Route::put('/update-blog/{slug}', [UserviewController::class, 'update'])->name('update-blog-user')->middleware('auth');
// Route::get('/tentang', [UserviewController::class, 'about'])->name('about-web-user');
// Route::get('/kontak', [UserviewController::class, 'contact'])->name('contact-web-user');




Route::prefix('auth')->group(function () {
    Route::prefix('login')->group(function () {
        Route::get('/',[AuthController::class,'loginview'])->name('login-blade');
        Route::post('/login-check',[AuthController::class,'login'])->name('login');
    });
    Route::prefix('register')->group(function () {
        Route::get('/',[AuthController::class,'registerview'])->name('register-blade');
        Route::post('/register-check',[AuthController::class,'register'])->name('register');
    });
    Route::get('/logout',[AuthController::class,'logout'])->name('logout');
});