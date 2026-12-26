<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    function index(){
      $name="parvez alam";
      $users=['anil','parvez','zainu','khadija','irfa'];
        return view('user',['users'=>$users]);
    }   
}

