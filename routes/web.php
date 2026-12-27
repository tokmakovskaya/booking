<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [NewsController::class, 'homepage'])->name('welcome');

Route::resource('news', NewsController::class)
    ->only(['index', 'show'])
    ->whereNumber('news');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/businesses', [BookingController::class, 'index'])->name('businesses.index');
Route::get('/businesses/{business}', [BookingController::class, 'show'])->name('businesses.show');
Route::get('/services/{service}/schedule', [BookingController::class, 'schedule'])->name('services.schedule');
Route::middleware('auth')->group(function () {
    Route::get('/appointments/create', [BookingController::class, 'confirm'])->name('appointments.create');
    Route::post('/appointments', [BookingController::class, 'store'])->name('appointments.store');
    Route::patch('/appointments/{id}/cancel', [BookingController::class, 'cancel'])
        ->whereNumber('id')->name('appointments.cancel');
});
