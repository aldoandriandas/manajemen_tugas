<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');



route::middleware('isLogin')->group(function () {
    // Login
    route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/loginProses', [AuthController::class, 'loginProses'])
        ->name('loginProses');
});


// Logout
route::get('logout', [AuthController::class, 'logout'])->name('logout');

route::middleware('checkLogin')->group(function () {
    // Dashboard
    route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Tugas
    route::get('tugas', [TugasController::class, 'index'])->name('tugas');
    route::get('/tugas/pdf', [TugasController::class, 'pdf'])->name('tugasPdf');


    route::middleware('isAdmin')->group(function () {
        // User
        route::get('/user', [UserController::class, 'index'])->name('user');
        route::get('/user/create', [UserController::class, 'create'])->name('userCreate');
        route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('userEdit');
        route::post('/user/update/{id}', [UserController::class, 'update'])->name('userUpdate');
        route::delete('/user/destroy/{id}', [UserController::class, 'delete'])->name('userDestroy');
        route::post('/user/store', [UserController::class, 'store'])->name('userStore');
        route::get('/user/excel', [UserController::class, 'excel'])->name('userExcel');
        route::get('/user/pdf', [UserController::class, 'pdf'])->name('userPdf');


        // Tugas

        route::get('tugas/create', [TugasController::class, 'create'])->name('tugasCreate');
        route::post('tugas/store', [TugasController::class, 'store'])->name('tugasStore');
        route::get('tugas/edit/{id}', [TugasController::class, 'edit'])->name('tugasEdit');
        route::post('tugas/update/{id}', [TugasController::class, 'update'])->name('tugasUpdate');
        route::delete('tugas/delete/{id}', [TugasController::class, 'delete'])->name('tugasDelete');
        route::get('/tugas/excel', [TugasController::class, 'excel'])->name('tugasExcel');
    });
});
