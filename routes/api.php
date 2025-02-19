0<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login',[App\Http\Controllers\api\UserController::class,'login']);
Route::post('/register',[App\Http\Controllers\api\UserController::class,'register']);
Route::post('san/logout',[App\Http\Controllers\api\UserController::class,'logout']);
Route::post('/add_order',[App\Observers\OrderObserver::class,'created']);

Route::get('/send',[App\Http\Controllers\api\UserController::class,'sendNotify']) ;
Route::get('/mail',[App\Http\Controllers\api\UserController::class,'SendByMail']) ;



Route::get('/area',[App\Http\Controllers\api\AreaController::class,'index']) ;
