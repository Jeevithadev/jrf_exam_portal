<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', function () {
    return redirect()->route('login');
});

//captcha route
Route::get('/refresh-captcha', function () {
    return response()->json(['captcha' => captcha_img()]);
});

/*Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// student controller routes
Route::prefix('student')->name('student.')->middleware('auth')->group(function () {
    Route::get('/form/{step?}', [StudentController::class, 'show'])->name('form.show');
    Route::post('/form/{step}', [StudentController::class, 'save'])->name('form.save');
    
});

Route::get('/form/printapplication', [StudentController::class, 'printApplication'])->name('student.print');

require __DIR__.'/auth.php';

