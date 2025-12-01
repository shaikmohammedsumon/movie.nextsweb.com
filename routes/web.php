<?php

use App\Http\Controllers\Dashboard\PostController;
use App\Http\Controllers\Frontend\HoleController;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\EmailController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\ProfileSettingController;
use App\Http\Controllers\Dashboard\HRAdministratorController;



Route::get('/', [HoleController::class,'index'])->name('home');
Route::get('/single/{slug}', [HoleController::class,'single'])->name('single');
Route::get('/view/category/{slug}', [HoleController::class,'category'])->name('category.search');
Route::get('/search/{slug}', [HoleController::class,'search'])->name('search');

Route::get('/search', [HoleController::class, 'search'])->name('movies.search');


Auth::routes();


Route::middleware(['rolechack'])->group(function () {
    //dashboard
    Route::get('/admin', [DashboardController::class, 'index'])->name('dashboard');
    // category
    Route::resource('category', CategoryController::class);

    //Post
    Route::get('post', [PostController::class, 'index'])->name('post');
    Route::get('post/create', [PostController::class, 'create'])->name('post.create');
    Route::POST('post/create/save', [PostController::class, 'save'])->name('post.create.save');
    Route::get('post/edit/{slug}', [PostController::class, 'edit'])->name('post.edit');
    Route::POST('post/update/{slug}', [PostController::class, 'update'])->name('post.update');
    Route::get('post/delete/{slug}', [PostController::class, 'delete'])->name('post.delete');
    Route::get('post/status/{slug}', [PostController::class, 'status'])->name('post.status');





    // Profile Settings
    Route::get('profile', [ProfileSettingController::class, 'index'])->name('profile.index');
    Route::post('profile/name', [ProfileSettingController::class, 'name'])->name('profile.name');
    Route::post('profile/password', [ProfileSettingController::class, 'password'])->name('profile.password');
    Route::post('profile/image', [ProfileSettingController::class, 'image'])->name('profile.image');


    //HR Administrato
    Route::get('administrato', [HRAdministratorController::class, 'index'])->name('hr.administrato');
    Route::get('administrato/delete{id}', [HRAdministratorController::class, 'delete'])->name('hr.administrato.delete');
    Route::POST('administrato/role{id}', [HRAdministratorController::class, 'role'])->name('hr.administrato.role');
    Route::get('administrato/status{id}', [HRAdministratorController::class, 'status'])->name('hr.administrato.status');
});


Route::get('/forget/password', [EmailController::class, 'index'])->name('forget.password');
Route::middleware(['forgetAccess'])->group(function () {
    Route::POST('/forget/password/code', [EmailController::class, 'code'])->name('forget.password.code');
    Route::get('/forget/password/code/verify/{slug}', [EmailController::class, 'verify'])->name('forget.password.code.verify');
    Route::POST('/forget/password/code/verify/submit/{slug}', [EmailController::class, 'verifysubmit'])->name('forget.password.code.verify.submit');
    Route::get('/set/new/forget/password/{slug}', [EmailController::class, 'senNewPassword'])->name('set.new.forget.password');
    Route::POST('/update/forget/password/{slug}', [EmailController::class, 'update'])->name('update.forget.password');
});




