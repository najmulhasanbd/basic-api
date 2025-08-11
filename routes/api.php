<?php

use App\Http\Controllers\UserApiController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/users/{id?}', [UserApiController::class, 'showUser']);
Route::post('/add', [UserApiController::class, 'addUser']);
Route::post('/add-multi', [UserApiController::class, 'addUserMulti']);
Route::put('user-update/{id?}', [UserApiController::class, 'updateuser']);
Route::patch('user-single-update/{id?}', [UserApiController::class, 'updateuserpatch']);
Route::delete('delete-user/{id}', [UserApiController::class, 'deleteUser']);
Route::delete('delete-user-json', [UserApiController::class, 'deleteUserjson']);
Route::delete('delete-users/{ids}', [UserApiController::class, 'deleteUsers']);
Route::delete('delete-users-json', [UserApiController::class, 'deleteUsersjson']);
