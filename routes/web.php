<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController; // Pour integrer le fichier Index
use App\Http\Controllers\AboutController; // Pour integrer le fichier About
use App\Http\Controllers\For_usController; // Pour integrer le fichier For_us


/*
* rajouter Route::middleware('auth')->group(function () {} 
* pour que seulement les utilisateur connecter puissent avoir accès  
*/

/*pour l'index*/
Route::get('/index', [IndexController::class, 'index'])->name('index');

/*pour About*/
Route::get('/about_us', [AboutController::class, 'about_us'])->name('about_us');

/* Pour la racine que je ne tombe pas directe sur la view welcome */
Route::get('/' , [IndexController::class, 'index'])->name('index') ;

/*pour For_us*/
Route::get('/for_us', [For_usController::class, 'for_us'])->name('for_us');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
