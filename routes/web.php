<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhotoController;

Route::get('/', function () {
    return redirect()->route('photos.index');
});

Route::resource('photos', PhotoController::class);
Route::get('/about', function () {
    return view('photos.about');
})->name('photos.about');
