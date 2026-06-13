<?php

use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;


// Route::inertia('/', 'Welcome')->name('home');

Route::get('/', function () {
    if(!auth()->check()){
        return inertia('user/Login');
    }else{
        $role = auth()->user()->profile->role;
        if($role == "admin"){
            return inertia("user/AdminHome");
        }else if($role == "employer"){
            return inertia("user/EmployerHome");
        }else{
            return inertia("user/CandidateHome");
        }
    }
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

Route::get('user/login', [UserProfileController::class, 'login_page'])->name('user/login');
Route::post('user/login', [UserProfileController::class, 'login'])->name('user/login-post');
Route::post('user/logout', [UserProfileController::class, 'logout'])->name('user/logout');
Route::get('user/create-candidate', [UserProfileController::class, 'create_candidate_page'])->name('user/create-candidate');
Route::post('user/create-candidate', [UserProfileController::class, 'create_candidate'])->name('user/create-candidate-post');

require __DIR__.'/settings.php';
