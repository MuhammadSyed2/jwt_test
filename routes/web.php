<?php

use App\Http\Controllers\ChunkUploadController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/upload', function () {
    return view('chunk');
})->name('upload.form');

// Route::post('/upload/chunk', [ChunkUploadController::class, 'upload'])->name('upload.chunk');
Route::match(['POST', 'PATCH'],'uploadchunks',ChunkUploadController::class)->name('uploadchunks');
