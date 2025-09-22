<?php

use App\Http\Controllers\MovieController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

 //Route::get('/movie-ticket', [MovieController::class,'index']);
// //Parameter using routes
// Route::get('/movie-ticket/create', function ($firstname,$lastname) {
//    return $firstname . " " . $lastname;
// });

route::resource('movie-ticket', MovieController::class);
Route::get('/movie-ticket', [MovieController::class,'index'])->name('movies.index');
Route::post('/movie-ticket/create', [MovieController::class, 'store'])->name('movies.store');
Route::get('/movie-ticket/view/{id}', [MovieController::class, 'view'])->name('movies.view');
Route::put('/movie-ticket/update/{id}', [MovieController::class, 'update'])->name('movies.update');

route::resource('order', OrderController::class);
Route::get('/order/create', [OrderController::class, 'create'])->name('orders.create');
Route::post('/order/store', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/order/view/{id}', [OrderController::class, 'view'])->name('orders.view');
//Route::get('/movie-ticket/view/{id}', [OrderController::class, 'show'])->name('orders.view');
