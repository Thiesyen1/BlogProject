<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;

Route::get('/', [HomeController::class, 'homepage']);


Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/post_page', [AdminController::class, 'post_page']);

Route::post('/add_post', [AdminController::class, 'add_post']);

Route::get('/show_post', [AdminController::class, 'show_post']);

Route::get('/show_categories', [AdminController::class, 'show_categories']);

Route::get('/add_category_page', [AdminController::class, 'add_category_page']);

Route::post('/add_category', [AdminController::class, 'add_category']);

Route::get('/delete_post/{id}', [AdminController::class, 'delete_post']);

Route::get('/edit_page/{id}', [AdminController::class, 'edit_page']);

Route::post('/update_post/{id}', [AdminController::class, 'update_post']);

Route::get('/post_details/{id}', [HomeController::class, 'post_details']);

Route::get('/create_post', [HomeController::class, 'create_post'])->middleware('auth');

Route::post('/user_post', [HomeController::class, 'user_post'])->middleware('auth');

Route::get('/my_post', [HomeController::class, 'my_post'])->middleware('auth');

Route::get('/my_post_del/{id}', [HomeController::class, 'my_post_del'])->middleware('auth');

Route::get('/mypost_edit_page/{id}', [HomeController::class, 'mypost_edit_page']);

Route::post('/my_post_update/{id}', [HomeController::class, 'my_post_update'])->middleware('auth');

Route::get('/accept_post/{id}', [AdminController::class, 'accept_post']);

Route::get('/reject_post/{id}', [AdminController::class, 'reject_post']);

Route::get('/edit_cat_page/{id}', [AdminController::class, 'edit_cat_page']);

Route::post('/update_category/{id}', [AdminController::class, 'update_category']);

Route::get('/category_delete/{id}', [AdminController::class, 'category_delete']);

Route::get('/show_admin', [AdminController::class, 'show_admin']);

Route::get('/add_admin_page', [AdminController::class, 'add_admin_page']);

Route::post('/add_admin', [AdminController::class, 'add_admin']);

Route::get('/edit_admin_page/{id}', [AdminController::class, 'edit_admin_page']);

Route::post('/update_admin/{id}', [AdminController::class, 'update_admin']);

Route::get('/admin_delete/{id}', [AdminController::class, 'admin_delete']);

Route::get('/show_normal_users', [AdminController::class, 'show_normal_users']);

Route::get('/edit_normalUsers_page/{id}', [AdminController::class, 'edit_normalUsers_page']);

Route::post('/update_normalUsers/{id}', [AdminController::class, 'update_normalUsers']);

Route::get('/normalUsers_delete/{id}', [AdminController::class, 'normalUsers_delete']);

