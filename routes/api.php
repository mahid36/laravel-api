<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/tasks', function () {
    return response()->json([
        'message' => 'API Working'
    ]);
});
Route::get('/okay',function(){
    return response()->json([
        'message'=> 'tmr maire bap',
        'status'=>'400'
    ]);
});
