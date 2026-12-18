<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Authcontroller;


Route::get('user',[UserController::class,'index']);
Route::get('adduser',[UserController::class,'addUser']);
Route::get('userdetails/{name}',[UserController::class,'userDetails']);
Route::get('show-data',[UserController::class,'showData']);




Route::get('login/{type}',[Authcontroller::class,'login']);

// Route::view("login","login",["type"=>"admin"]);

// Route::view("register","signup");
// Route::view("signup","signup");


// Route::get("signup",function(){
//     return view("signup");
// });


// Route::get("login/{type}",function($type){
//     return view("login",['type'=>$type]);
// });





// Route::get('/', function () {
//     return view('welcome');
// });





// Route::get('/home', function () {
//     return view('home');
//     // return "<h1>Hello this is home parvez alaam</h1>";
// });


// Route::get('/about/{name}/{other}', function ($name,$other) {
//     return view('about', ["name"=>$name, "other"=>$other]);
//     // return $name;
// });




// // For the contact page to open welcome page
// Route::redirect('/wind','/');
// Route::redirect('/login','/about');



// //  this is direct route to call the contact without creating the contact page
// Route::get('/contact', function() {
//     // return view('contact');
//      return "<h1>Hello this is contact parvez alaam</h1>";
// });