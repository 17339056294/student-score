<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScoreController;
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

#Route::get('/', function () {
#    return view('welcome');
#});
#
Route::get('/score', [ScoreController::class, 'index'])->name('scores.index');
Route::post('/score', [ScoreController::class, 'store'])->name('scores.store');
Route::put('/score/{id}', [ScoreController::class, 'update'])->name('scores.update');
Route::delete('/score/{id}', [ScoreController::class, 'destroy'])->name('scores.destroy');
