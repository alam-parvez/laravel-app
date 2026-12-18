<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    function index(){
        return "this is user controller";
    }
    function addUser(){
        return "this is add user controller";
    }
    function userDetails($name){
        return "details of ".$name." user is here";
    }
    function showData(){
        return view('user.about');
    }
}
