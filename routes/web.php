<?php

use Illuminate\Support\Facades\Route;



use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

Route::get('/',[UserController::class,'index']);

// Route::view("login","login",["type"=>"admin"]);
// Route::view("signup","signup");
// Route::view("register ","signup");

// Route::get("signup",function(){
//     return view("signup","signup");
//     });


// Route::get("login/{type}",function($type){
//     return view("login",['type'=>$type]);
//     });
    
Route::get("login/{type}",[AuthController::class,'login']);