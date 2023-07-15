<?php

namespace App\Http\Controllers;

use App\Models\app_access_tbl;
use App\Models\company_master_tbl;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\DB;


class companyusersubmit extends Controller
{
    public function companyusersubmit(){

        $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        $accdate=Carbon::parse($Acc->Company_Account_Validity);
        $current=Carbon::now();
            if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){
                
                return redirect('Suspend');
            
            }
            
        $user=Auth::user();

        $select=User::where('Company_ID','=',$user->Company_ID)->paginate(6);

        $access=app_access_tbl::all();
        
        return view('/Admin/Company_user_manage')->with(['select'=>$select,'access'=>$access]);
    }

    public function check(){
        $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
            if($Acc->Company_Account_Suspend==0){
                return redirect('Suspend');
            }

        $user=Auth::user();
        $access=app_access_tbl::where('Company_ID','=',Auth::user()->Company_ID)->orwhere('Access_ID','=',3)->get();
        // dd($access);
        $select=company_master_tbl::where('Company_ID','=',$user->Company_ID)->first();

        return view('/Admin/Inputs/Admin_companyinput')->with(['select'=>$select,'access'=>$access]);
    }

    public function companyuserinput(Request $request){

        $attributes = request()->validate([
            'name'=>['required','max:25','min:3'],
            'email'=>'required|email|unique:users,email',
            'password'=> 'required|confirmed|min:6',
        ]);

        if($attributes)
        {
            $input= new User();
            $input->name=$request->input('name');
            $input->Company_ID=$request->input('inputCompany');
            $input['Uuid']=Str::uuid();
            $input->phone=$request->input('phone');
            $input->User_Role=$request->input('Role');
            $input->Access_ID=$request->input('Role');
            $input->email=$request->input('email'); 
            $input->User_Description=$request->input('Description');
            $input->password = $request->input('password');
            $input->created_at = Carbon::now()->tz('Asia/Kolkata');

            $input->save();

            return redirect('Company-User-Manage');
        }
        else{
            return redirect('Company-User-Manage')->withErrors('name','email','password');
        }
    }
}
