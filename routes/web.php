<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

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



Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {
        Route::get('/', function () {
            return view('welcome');
        })->name('welcome');

        Auth::routes();

        Route::group(['middleware' => 'checkrole'], function () {


            Route::get('/home', 'HomeController@index')->name('home');
            //users crud
            Route::get('/users/{id}', 'UserController@show')->name('users.show');

            Route::get('/users/delete/{id}', 'UserController@delete')->name('users.delete');

            Route::get('/users/edit/{id}', 'UserController@edit')->name('users.edit');
            Route::post('/users/saveupdate/', 'UserController@saveupdate')->name('users.saveupdate');

            // products crud
            Route::get('/products/create/', 'ProductController@create')->name('products.create');
            Route::post('/products/store/', 'ProductController@store')->name('products.store');

            Route::get('/products/show/{product}', 'ProductController@show')->name('products.show');

            Route::get('/products/delete/{product}', 'ProductController@delete')->name('products.delete');

            Route::get('/products/edit/{product}', 'ProductController@edit')->name('products.edit');
            Route::put('/products/update/{product}', 'ProductController@update')->name('products.update');

            //categories crud
            Route::get('/categories/create/', 'CategoryController@create')->name('categories.create');
            Route::post('/categories/store/', 'CategoryController@store')->name('categories.store');


            Route::get('/categories/show/{category}', 'CategoryController@show')->name('categories.show');

            Route::delete('/categories/{category}', 'CategoryController@destroy')->name('categories.delete');

            Route::get('/categories/edit/{category}', 'CategoryController@edit')->name('categories.edit');
            Route::put('/categories/update/{category}', 'CategoryController@update')->name('categories.update');

            //orders crud
            Route::get('/orders/create/', 'OrderController@create')->name('orders.create');
            Route::post('/orders/store/', 'OrderController@store')->name('orders.store');


            Route::get('/orders/show/{order}', 'OrderController@show')->name('orders.show');

            Route::delete('/orders/{order}', 'OrderController@destroy')->name('orders.destroy');

            Route::get('/orders/edit/{order}', 'OrderController@edit')->name('orders.edit');
            Route::put('/orders/update/{order}', 'OrderController@update')->name('orders.update');
        });
    }
);
