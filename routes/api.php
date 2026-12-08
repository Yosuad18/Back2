<?php

use App\Http\Controllers\CountryController;
use App\Http\Controllers\FigtherController;
use App\Http\Controllers\RecordController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('country', [CountryController::class, 'apiIndex']);
Route::post('country', [CountryController::class, 'apiStore']);
Route::get('country/{id}', [CountryController::class, 'apiShow'])->name('country.show');
Route::put('country/{id}', [CountryController::class, 'apiUpdate'])->name('country.update');
Route::delete('country/{id}', [CountryController::class, 'apiDestroy'])->name('country.destroy');

Route::get('figther', [FigtherController::class, 'apiIndex']);
Route::post('figther', [FigtherController::class, 'apiStore']);
Route::get('figther/{id}', [FigtherController::class, 'apiShow'])->name('figther.show');
Route::put('figther/{id}', [FigtherController::class, 'apiUpdate'])->name('figther.update');
Route::delete('figther/{id}', [FigtherController::class, 'apiDestroy'])->name('figther.destroy');

Route::get('record', [RecordController::class, 'apiIndex']);
Route::post('record', [RecordController::class, 'apiStore']);
Route::get('record/{id}', [RecordController::class, 'apiShow'])->name('record.show');
Route::put('record/{id}', [RecordController::class, 'apiUpdate'])->name('record.update');
Route::delete('record/{id}', [RecordController::class, 'apiDestroy'])->name('record.destroy');

//ver bien las rutas