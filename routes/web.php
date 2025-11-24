<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return auth()->check() ? redirect()->route('stories.index') : view('welcome');
});

// Auth públicas
Route::get('/login', [\App\Http\Controllers\AuthController::class,'loginForm'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class,'login']);
Route::get('/register', [\App\Http\Controllers\AuthController::class,'registerForm'])->name('register');
Route::post('/register', [\App\Http\Controllers\AuthController::class,'register']);
Route::post('/logout', [\App\Http\Controllers\AuthController::class,'logout'])->name('logout');

Route::middleware(['web','auth'])->group(function () {
    Route::get('/perfil', [\App\Http\Controllers\ProfileController::class,'edit'])->name('profile.edit');
    Route::post('/perfil', [\App\Http\Controllers\ProfileController::class,'update'])->name('profile.update');

    Route::get('/cuentos', [\App\Http\Controllers\StoryController::class,'index'])->name('stories.index');
    Route::get('/cuentos/nuevo', [\App\Http\Controllers\StoryController::class,'create'])->name('stories.create');
    Route::post('/cuentos/generar', [\App\Http\Controllers\StoryController::class,'generate'])->name('stories.generate');
    Route::get('/cuentos/{story}', [\App\Http\Controllers\StoryController::class,'show'])->name('stories.show');
    Route::post('/cuentos/{story}/favorito', [\App\Http\Controllers\StoryController::class,'toggleFavorite'])->name('stories.favorite');
    Route::post('/perfil/omitir', function() { session(['profile_prompt_dismissed' => true]); return back(); })->name('profile.dismiss');
});
