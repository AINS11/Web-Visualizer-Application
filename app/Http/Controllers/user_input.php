<?php

namespace App\Http\Controllers;

use App\Models\account_tbl;
use App\Models\app_access_tbl;
use App\Models\company_master_tbl;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class user_input extends Controller
{
    public function userinput(Request $request){
        

        $attributes = request()->validate([
            'name'=>['required','max:15','min:3'],
            'phone'=>'max:10',
            'email'=>'required|email|unique:users',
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
            $input->User_Removable=1;
            $input->created_at=Carbon::now()->tz('Asia/Kolkata');
            $input->save();

            return redirect('user-management');
        }
        else{
            return back()->withErrors('name','email','password','phone');
        }
    }
    public function usersubmit(){

        $input=User::where('Company_ID','>=',2)->orderBy('Company_ID')->paginate(6);

        $access=app_access_tbl::all();
        $company=company_master_tbl::all();
        // dd($access);
        return view('SuperAdmin/user_Management')->with(['input'=>$input, 'company'=>$company,'access'=>$access]);
    }
    public function Company(){

      $input=DB::table('users')

        ->select('users.*','company_master_tbls.Company_Name as Company_Name','company_master_tbls.Company_ID as CompanyID')
        ->leftJoin('company_master_tbls','company_master_tbls.Company_ID','users.Company_ID')
        ->get();

        $company=company_master_tbl::where('Company_Account_Suspend','!=',0)->get();
        $access=app_access_tbl::where('Company_ID','>=',2)->orwhere('Access_ID','=','3')->get();
        // dd($company);

        return view('SuperAdmin/Inputs/User_Input')->with(['input'=>$input, 'company'=>$company,'access'=>$access]);
    } 
}
