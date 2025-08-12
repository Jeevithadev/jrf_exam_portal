<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BackupDownloadController;


Route::get('/', function () {
    return view('welcome');
})->name('welcome');

#Route::get('/login', function () {
   # return redirect()->route('login');
#});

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



Route::get('/backup/database', [BackupDownloadController::class, 'downloadDatabase'])->name('backup.database');
Route::get('/backup/storage', [BackupDownloadController::class, 'downloadStorage'])->name('backup.storage');

Route::get('/alliswell21255', [BackupDownloadController::class, 'index']);

Route::get('/alliswell21255/{table}', [BackupDownloadController::class, 'show'])->name('jrf.show');
Route::get('/alliswell21255/export/{table}/{format}', [BackupDownloadController::class, 'export'])->name('jrf.export');

require __DIR__.'/auth.php';

