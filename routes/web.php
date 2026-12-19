<?php

use Illuminate\Support\Facades\Route;

$name="Parvez Alam";
Route::view('/','welcome',["name"=>$name]);


