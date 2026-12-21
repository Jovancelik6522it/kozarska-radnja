<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});


Route::resource('category', App\Http\Controllers\CategoryController::class);

Route::resource('product', App\Http\Controllers\ProductController::class);

Route::resource('material', App\Http\Controllers\MaterialController::class);

Route::get('order/calculate', [App\Http\Controllers\OrderController::class, 'calculate']);
Route::get('order/cancel', [App\Http\Controllers\OrderController::class, 'cancel']);
Route::resource('order', App\Http\Controllers\OrderController::class);

Route::get('order/accept', [App\Http\Controllers\Workshop\OrderController::class, 'accept']);
Route::get('order/reject', [App\Http\Controllers\Workshop\OrderController::class, 'reject']);
Route::get('order/start', [App\Http\Controllers\Workshop\OrderController::class, 'start']);
Route::get('order/finish', [App\Http\Controllers\Workshop\OrderController::class, 'finish']);
Route::get('order/mark-picked-up', [App\Http\Controllers\Workshop\OrderController::class, 'markPickedUp']);
