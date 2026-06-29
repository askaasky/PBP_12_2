<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReadingController;

Route::get('/', [ReadingController::class, 'index']);
Route::get('/create', [ReadingController::class, 'create']);
Route::post('/store', [ReadingController::class, 'store']);
Route::delete('/delete/{id}', [ReadingController::class, 'destroy']);