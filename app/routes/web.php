<?php

use Illuminate\Support\Facades\Route;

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

// Authentication Routes (Public)
Route::get('/login', 'App\Http\Controllers\AuthController@login')->name('login');
Route::get('/register', 'App\Http\Controllers\AuthController@signup')->name('register');
Route::post('/login', 'App\Http\Controllers\AuthController@loginUser');
Route::post('/register', 'App\Http\Controllers\AuthController@register');
Route::post('/logout', 'App\Http\Controllers\AuthController@logout')->name('logout');

// Protected Routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        $livestockCount = \App\Models\Livestock::count();
        $usersCount = \App\Models\User::count();
        $farmersCount = \App\Models\Farmer::count();
        $fieldsCount = \App\Models\Field::count();

        return view('index', compact('livestockCount', 'usersCount', 'farmersCount', 'fieldsCount'));
    });

    // User Management Routes
    Route::get('/users', 'App\Http\Controllers\UsersController@index')->name('users.index');
    Route::get('/users/create', 'App\Http\Controllers\UsersController@create')->name('users.create');
    Route::post('/users', 'App\Http\Controllers\UsersController@store')->name('users.store');
    Route::get('/users/{id}/edit', 'App\Http\Controllers\UsersController@edit')->name('users.edit');
    Route::put('/users/{id}', 'App\Http\Controllers\UsersController@update')->name('users.update');
    Route::delete('/users/{id}', 'App\Http\Controllers\UsersController@destroy')->name('users.destroy');

    // Field Management Routes
    Route::get('/fields', 'App\Http\Controllers\FieldsController@index')->name('fields.index');
    Route::get('/fields/create', 'App\Http\Controllers\FieldsController@create')->name('fields.create');
    Route::post('/fields', 'App\Http\Controllers\FieldsController@store')->name('fields.store');
    Route::get('/fields/{id}/edit', 'App\Http\Controllers\FieldsController@edit')->name('fields.edit');
    Route::put('/fields/{id}', 'App\Http\Controllers\FieldsController@update')->name('fields.update');
    Route::delete('/fields/{id}', 'App\Http\Controllers\FieldsController@destroy')->name('fields.destroy');

    // Farmer Management Routes
    Route::get('/farmers', 'App\Http\Controllers\FarmersController@index')->name('farmers.index');
    Route::get('/farmers/create', 'App\Http\Controllers\FarmersController@create')->name('farmers.create');
    Route::post('/farmers', 'App\Http\Controllers\FarmersController@store')->name('farmers.store');
    Route::get('/farmers/{id}/edit', 'App\Http\Controllers\FarmersController@edit')->name('farmers.edit');
    Route::put('/farmers/{id}', 'App\Http\Controllers\FarmersController@update')->name('farmers.update');
    Route::delete('/farmers/{id}', 'App\Http\Controllers\FarmersController@destroy')->name('farmers.destroy');

    // Livestock Management Routes
    Route::get('/livestock', 'App\Http\Controllers\LivestockController@index')->name('livestock.index');
    Route::get('/livestock/create', 'App\Http\Controllers\LivestockController@create')->name('livestock.create');
    Route::post('/livestock', 'App\Http\Controllers\LivestockController@store')->name('livestock.store');
    Route::get('/livestock/{id}/edit', 'App\Http\Controllers\LivestockController@edit')->name('livestock.edit');
    Route::put('/livestock/{id}', 'App\Http\Controllers\LivestockController@update')->name('livestock.update');
    Route::delete('/livestock/{id}', 'App\Http\Controllers\LivestockController@destroy')->name('livestock.destroy');
});











