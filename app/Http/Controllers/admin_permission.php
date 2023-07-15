<?php

namespace App\Http\Controllers;

use App\Models\app_access_tbl;
use App\Models\company_master_tbl;
use App\Models\User;
use App\Models\role_master_tbl;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class admin_permission extends Controller
{
    public function RemoveAssign($id){

        $user=User::where('Company_ID','=',Auth::user()->Company_ID)->where('User_Role','>',2)->where('Access_ID','=',$id)->get();
        for ($i=0; $i <sizeof($user)  ; $i++) { 
            $user[$i]->Access_ID=null;
            $user[$i]->save();
        }

        return redirect('Admin-Company-Permission');
    }
    public function check(){

        $select=app_access_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
        $role=role_master_tbl::where('Role_ID','>',2)->where('Role_ID','<=',3)->get();
        // dd($role);
        $input=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
        $user=User::where('Company_ID','=',Auth::user()->Company_ID)->get();
    
        
        
        return view('Admin/Inputs/Admin_permissioninput')->with(['role'=>$role,'select'=>$select,'input'=>$input,'user'=>$user]);
    }

    public function perinput(Request $request){

        $select=new app_access_tbl;
        $input=new role_master_tbl;

        $select->Dashboard=$request->has('Dashboard');
        $select->User_Manage=$request->has('User_Manage');
        $select->Device_Manage=$request->has('Device_Manage');
        $select->Program_Manage=$request->has('Program_Manage');
        $select->DataService_Manage=$request->has('DataService_Manage');
        $select->DataPublish_Manage=$request->has('DataPublish_Manage');
        $select->Role_manage=$request->has('Role_manage');
        $select->Access_Manage=$request->has('Access_Manage');
        $select->Access_Name=$request->input('Access_Name');
        $select->Company_ID=$request->input('inputCompany');
        $select->Access_Description=$request->input('Access_Description');
        $select->created_at = Carbon::now()->tz('Asia/Kolkata');
        
        $select->save();


        $input->Role_ID=$select->Access_ID;
        $input->Role_Name=$request->input('Access_Name');
        // dd($request->input('Access_Name'));

        $input->save();
        
        return redirect('Admin-Company-Permission');
    }

    public function persubmit(){

        $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        $accdate=Carbon::parse($Acc->Company_Account_Validity);
        $current=Carbon::now();
            if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){
                return redirect('Suspend');
            }

        $input=app_access_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
        $users=User::where('Company_ID','=',Auth::user()->Company_ID)->get();
        $see=User::where('id','=',Auth::user()->id)->first();
     

        
        return view('Admin/Permission/Admin_permission')->with(['input'=>$input,'users'=>$users,'see'=>$see]);
    }

}
