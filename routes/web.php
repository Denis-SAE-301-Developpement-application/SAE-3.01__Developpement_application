<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController; // Pour integrer le fichier Index
use App\Http\Controllers\AboutController; // Pour integrer le fichier About
use App\Http\Controllers\For_usController; // Pour integrer le fichier For_us
use App\Http\Controllers\Form_QuestionController; // Pour integrer le fichier form_question
use App\Http\Controllers\UserPageController; // Pour integrer le fichier user_page

/*-------------------------------------- PARTIE : GET du site --------------------------------------*/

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

/*pour Form_quetion*/
Route::get('/form_question', [Form_QuestionController::class, 'form_question'])->name('form_question');

/*pour User_page*/
Route::get('/user_page', [UserPageController::class, 'lecture_session'])->name('user_page');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*-------------------------------------- PARTIE : POST du site --------------------------------------*/

Route::post('/form_question/form_submit', [Form_QuestionController::class, 'form_submit'])->name('form_submit');


require __DIR__.'/auth.php';
