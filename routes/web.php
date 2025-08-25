<?php

use App\Http\Controllers\InquiryController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'forms.home');
Route::view('/contact-us', 'forms.contact');
Route::view('/program', 'forms.program');

Route::post('/inquiry/{type}', [InquiryController::class, 'store'])->name('inquiry.store');
