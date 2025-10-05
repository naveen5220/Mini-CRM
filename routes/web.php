<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', function () {
    return view('home');
});
Route::get('/dashboard', function () {
    return view('home');
});

Auth::routes();

// Admin-only routes
Route::middleware(['admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return 'Welcome, Admin!';
    });

});
Route::resource('companies', App\Http\Controllers\CompanyController::class);
Route::resource('employees', App\Http\Controllers\EmployeeController::class);

