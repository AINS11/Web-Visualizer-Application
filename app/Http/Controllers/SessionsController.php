<?php

namespace App\Http\Controllers;

use App\Models\app_access_tbl;
use App\Models\company_master_tbl;
use App\Models\User;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SessionsController extends Controller
{
    public function create()
    {
        return view('session.login-session');
    }
    public function store()
    {
        $attributes = request()->validate([
            'email'=>'required|email',
            'password'=>'required' 
        ]);

        $user =User::where('email',request()->email)->first();
        $select=app_access_tbl::all();

        if(Auth::attempt($attributes) && ($user->User_Role==1))
        {
            request()->session()->regenerate();
            return redirect('dashboard')->with(['success'=>'You are SuperAdmin.','select'=>$select]);
        }
        elseif(Auth::attempt($attributes) && ($user->User_Role==2))
        {
            request()->session()->regenerate();

            return redirect('Admin-dashboard')->with(['success'=>'You are Admin .']);
        }
        elseif(Auth::attempt($attributes) && $user->User_Role>2)
        {
            session()->regenerate();
            return redirect('User-dashboard')->with(['success'=>'You are User .']);
        }
        else{
            // return redirect('dashboard')->with(['success'=>'You are SuperAdmin.']);
            return back()->withErrors(['email'=>'Email or password invalid.']);
        }
    }
    public function destroy()
    {
        Auth::logout();

        return redirect('/login')->with(['success'=>'You\'ve been logged out.']);
    }
}
