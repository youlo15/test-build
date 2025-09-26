<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\FormTemplateController;

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/forms', [FormTemplateController::class, 'index'])->name('forms.index');
    Route::get('/dashboard/forms/create', [FormTemplateController::class, 'builder'])->name('forms.builder');
    Route::post('/dashboard/forms/store', [FormTemplateController::class, 'store'])->name('forms.store');
    Route::get('/dashboard/forms/{id}', [FormTemplateController::class, 'render'])->name('forms.render');
});




require __DIR__.'/auth.php';
