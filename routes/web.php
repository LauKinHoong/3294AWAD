<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// handle request to view user profile
Route::get('/user/account/{id}', [UserController::class, 'display'])->name('view_profile');;

// handle request to edit user profile
Route::get('user/account/edit/{id}', [UserController::class, 'edit'])->name('edit_profile');

// handle request to submit updated user profile information
Route::put('user/account/update/{id}', [UserController::class, 'update'])->name('update_profile');
