<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    function index(){
        return response()->json([
            'data'=>'Shitol onek age cole geche'
        ]);
    }
    function store(Request $request){
        return response()->json([
            "name"=>'Shitol Sheikh',
            "email"=>'shitol@gmail.com'
        ]);
    }
}
