<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth',['except'=>['show','api']]);
    }
    public function home()
    {
        if(Auth::user()->User_Role==1){

            return redirect('dashboard');
        }
        elseif(Auth::user()->User_Role==2){
            return redirect('Admin-dashboard');
        }
        else{
            return redirect('User-dashboard');
        }
    }
}
