<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class AuthController extends Controller
{
    //
    function login($type){
        // // $type = "admin";
        // // return view('login',['type'=>$type]);

        // if(View::exists('login')){
        //     return "view is present";
        // }else
        // {
        //     return "view is not present";
        // }

        return view('user.login');
        return view('user.login');
        
    }
}
