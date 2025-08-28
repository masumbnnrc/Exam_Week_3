<?php
// Paste the following lines into routes/web.php:

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UploadController;

Route::get('/upload', [UploadController::class, 'create'])->name('upload.form');
Route::post('/upload', [UploadController::class, 'store'])->name('upload.store');
Route::get('/upload/success', [UploadController::class, 'success'])->name('upload.success');
