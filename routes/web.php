<?php

use App\Http\Controllers\FlightsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');
Route::get('flights', [FlightsController::class, 'index'])->name('flights');
Route::get('flights/add', [FlightsController::class, 'add'])->name('flights_add');
Route::post('store', [FlightsController::class, 'store'])->name('flights_store');
Route::post('update/{id}', [FlightsController::class, 'update'])->name('flights_update');
Route::get('edit/{id}', [FlightsController::class, 'edit'])->name('flights_edit');
Route::get('delete/{id}', [FlightsController::class, 'delete'])->name('flights_delete');
