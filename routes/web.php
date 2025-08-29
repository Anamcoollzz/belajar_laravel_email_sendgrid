<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::post('/', [App\Http\Controllers\ContactController::class, 'submit'])->name('contact.submit');
