<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('allProducts', 'Api\ProductController');
    Route::apiResource('categories', 'Api\CategoryController');
    Route::apiResource('orders', 'Api\OrderController');
});




Route::post('register', 'Api\AuthController@register');
Route::post('login', 'Api\AuthController@login');

//token  اي راوت  جوه المجموعة دي مش هتتفتح إلا لو المستخدم “مسجّل دخول” ومعاه  
Route::middleware('auth:sanctum')->group(function () {
    Route::get('index', 'Api\UserController@index');
    Route::get('profile', 'Api\UserController@profile');
});
