<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CartController;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Auth;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
/*
// handle request to view user profile
Route::get('/user/account/{id}', [UserController::class, 'display'])->name('view_profile');;

// handle request to edit user profile
Route::get('user/account/edit/{id}', [UserController::class, 'edit'])->name('edit_profile');

// handle request to submit updated user profile information
Route::put('user/account/update/{id}', [UserController::class, 'update'])->name('update_profile');
*/

Route::view('/', 'welcome');
//Route::get('/', [UserController::class,'welcome']);

Auth::routes();

Route::get('/login/admin', [LoginController::class, 'showAdminLoginForm']);

Route::get('/login/author', [LoginController::class, 'showAuthorLoginForm']);

Route::get('/register/admin', [RegisterController::class, 'showAdminRegisterForm']);

Route::get('/register/author', [RegisterController::class, 'showAuthorRegisterForm']);

Route::post('/login/admin', [LoginController::class, 'adminLogin']);

Route::post('/login/author', [LoginController::class, 'authorLogin']);

Route::post('/register/admin', [RegisterController::class, 'createAdmin']);

Route::post('/register/author', [RegisterController::class, 'createAuthor']);

Route::group(['middleware' => 'auth:author'], function () {
    Route::view('/author', 'author');
});

// Route::view('/author', 'author');

Route::group(['middleware' => 'auth:admin'], function () {
    Route::view('/admin', 'admin');
});

Route::get('logout', [LoginController::class, 'logout']);

Route::get('/home', [HomeController::class, 'index'])->name('home');

// Route::post('login', [LoginController::class, 'login']);
Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Route for computer items pages
Route::view('/computer','computer');
Route::get('/computer', [ItemController::class,'homedata']);
Route::get('/items', function () {
    return view('itemsinput');
});
Route::post('/items',[ItemController::class,'create']);
//Route::get('/items/edit',[PostController::class,'edit'])->middleware('can:isAdmin')->name('items.edit');
//Route::delete('/items/{item}',[PostController::class,'delete'])->name('items.delete');
Route::get('deleteitem/{id}', [ItemController::class,'deleteitem']);
Route::get('updateitem/{id}', [ItemController::class,'showform']);
Route::post('updateitem/{id}', [ItemController::class,'updateitem']);


// !!! User account !!!
//Route::view('/account','view_profile');
// handle request to view user profile
Route::get('/user/account/{id}', [UserController::class, 'display'])->name('view_profile');;

// handle request to edit user profile
Route::get('user/account/edit/{id}', [UserController::class, 'edit'])->name('edit_profile');

// handle request to submit updated user profile information
Route::put('user/account/update/{id}', [UserController::class, 'update'])->name('update_profile');

// !!! Purchase History !!!
//Route::view('/history','history');

// !!! Webpage directory !!!
Route::view('contactus','contactus');

// !!! Cart !!!
//Route::post('cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
//Route::post('cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
//Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('cart', [ItemController::class, 'cart']);
Route::get('addCart/{id}', [ItemController::class, 'addCart']);
Route::view('cart','cart');
Route::post('cart/removecart/{id}', [ItemController::class, 'removecart'])->name('cart.removecart');
Route::get('/checkout', [CartController::class,'checkout'])->name('checkout');
Route::post('/checkout', [CartController::class,'checkout'])->name('checkout');