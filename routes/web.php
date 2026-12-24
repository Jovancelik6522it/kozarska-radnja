<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Workshop\OrderController as WorkshopOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Ponuda i zalihe
Route::resource('category', CategoryController::class);
Route::resource('product', ProductController::class);
Route::resource('material', MaterialController::class);

// UC-01 i UC-03: kupac
Route::get('order/calculate', [OrderController::class, 'calculate'])->name('order.calculate');
Route::patch('order/{id}/cancel', [OrderController::class, 'cancel'])->name('order.cancel');

// UC-02: majstor
Route::patch('order/{id}/accept', [WorkshopOrderController::class, 'accept'])->name('order.accept');
Route::patch('order/{id}/reject', [WorkshopOrderController::class, 'reject'])->name('order.reject');
Route::patch('order/{id}/start', [WorkshopOrderController::class, 'start'])->name('order.start');
Route::patch('order/{id}/finish', [WorkshopOrderController::class, 'finish'])->name('order.finish');
Route::patch('order/{id}/picked-up', [WorkshopOrderController::class, 'markPickedUp'])->name('order.picked-up');

// resource ide poslednji
Route::resource('order', OrderController::class);
