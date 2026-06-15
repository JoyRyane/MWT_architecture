<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/details/{id}', [HomeController::class, 'detail'])->name('detail');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/change-language', function (Illuminate\Http\Request $request) {
    $lang = $request->language;
    session(['locale' => $lang]);
    app()->setLocale($lang);
    return redirect()->back();
})->name('change.language');

