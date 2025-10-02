<?php

use App\Http\Controllers\Meal;
use App\Http\Controllers\MealController;
use Illuminate\Support\Facades\Route;

// Main site routes
Route::get('/', [MealController::class, 'home'])->name('home');
Route::get('/meal', [MealController::class, 'index'])->name('meal');
Route::get('/contact', function () {
    return view('contact');
})->name('contact');
Route::get('/about', function (){
    return view('about');
})->name('about');

// Optional: keep if you have extra settings
require __DIR__.'/settings.php';



