<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;


class Authcontroller extends Controller
{
    //
    function login($type){
        // return "login function";
        // $type="admin";
        // $type="student";
        // return view('login',['type'=>$type]);
        // if(View::exists('login')){
        //     return "this is view is present in app";
        // }
        // else
        //     {
        //         return 'no view found';
        //     }
        return view('user.login');

    }
}
