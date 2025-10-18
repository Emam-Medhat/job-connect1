<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;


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
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', fn() => view('admin.dashboard'));
});

Route::middleware(['auth', 'employer','admin'])->group(function () {
    Route::get('/employer/dashboard', fn() => view('employer.dashboard'));
});

Route::middleware(['auth', 'jobseeker','admin'])->group(function () {
    Route::get('/jobseeker/dashboard', fn() => view('jobseeker.dashboard'));
});




Route::get('/', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/create', [JobController::class, 'create'])->middleware('auth')->name('jobs.create');
Route::post('/jobs', [JobController::class, 'store'])->middleware('auth')->name('jobs.store');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show')->middleware('auth');

Route::get('/jobs/{job}/apply', [ApplicationController::class, 'apply'])->middleware('auth')->name('jobs.apply');
Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->middleware('auth')->name('jobs.apply.store');


require __DIR__.'/auth.php';
