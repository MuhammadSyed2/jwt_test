<?php

use App\Http\Controllers\ChunkUploadController;
use App\Http\Controllers\CsvImportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/upload', function () {
    return view('chunk');
})->name('upload.form');

// Route::post('/upload/chunk', [ChunkUploadController::class, 'upload'])->name('upload.chunk');
Route::match(['POST', 'PATCH'],'uploadchunks',ChunkUploadController::class)->name('uploadchunks');

Route::post('csv_upload_crypto', [CsvImportController::class,'csv_upload_crypto'])->name('csv_upload_crypto');
