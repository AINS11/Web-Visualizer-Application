<?php

namespace App\Http\Controllers;

use App\Models\app_access_tbl;
use Carbon\Carbon;
use App\Models\company_master_tbl;
use App\Models\role_master_tbl;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class permission extends Controller
{
    public function AssignedSA($id){

        $user=User::where('Company_ID','>=',2)->where('User_Role','>=',2)->where('Access_ID','=',$id)->get();
        for ($i=0; $i <sizeof($user)  ; $i++) { 
            $user[$i]->Access_ID=null;
            $user[$i]->save();
        }
        return redirect('Permission');
    }
    public function check(){
        if(Auth::user()->User_Role==1){

        $select=app_access_tbl::all();
        $input=company_master_tbl::where('Company_ID','>=',2)->get();
        $role=role_master_tbl::where('Role_ID','>=',2)->where('Role_ID','<=',3)->get();

        return view('SuperAdmin/Inputs/Permission_input')->with(['input'=>$input,'role'=>$role,'select'=>$select]);
        }
        else{
            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
            $accdate=Carbon::parse($Acc->Company_Account_Validity);
            $current=Carbon::now();
            if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){
                
                return redirect('Suspend');
                
            }
            $select=app_access_tbl::all();
            $role=role_master_tbl::where('Role_ID','>',2)->where('Role_ID','<=',3)->get();
            
            return view('SuperAdmin/Inputs/Permission_input')->with(['role'=>$role,'select'=>$select]);
        }
    }

    public function perinput(Request $request){

 
        $select=new app_access_tbl;
        $input=new role_master_tbl;

        $select->Company_ID=$request->input('inputCompany');
        $select->SuperAdmin_Dashboard=$request->has('SuperAdmin_Dashboard');
        $select->Dashboard=$request->has('Dashboard');
        $select->User_Manage=$request->has('User_Manage');
        $select->Device_Manage=$request->has('Device_Manage');
        $select->Program_Manage=$request->has('Program_Manage');
        $select->DataService_Manage=$request->has('DataService_Manage');
        $select->DataPublish_Manage=$request->has('DataPublish_Manage');
        $select->Role_manage=$request->has('Role_manage');
        $select->Access_Manage=$request->has('Access_Manage');
        $select->created_at=Carbon::now()->tz('Asia/Kolkata');

        $select->Access_Name=$request->input('Access_Name');
        $input->Role_Name=$request->input('Access_Name');
        
        $select->Access_Description=$request->input('Access_Description');
        $select->save();

        // $input->App_Access_ID=$select->Access_ID;
        $input->Role_ID=$select->Access_ID;
        $input->Role_Name=$request->input('Access_Name');
        $input->save();

        
        
        return redirect('Permission');
    }

    public function persubmit(){

        if(Auth::user()->User_Role==1){
            // $input=app_access_tbl::all();
            $company=company_master_tbl::all();

            $input=app_access_tbl::where('Access_ID','>',3)->orderBy('Company_ID')->paginate(6);
            
            return view('SuperAdmin/Permission/Permission')->with(['input'=>$input,'company'=>$company]);
        }
        else{

            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
            $accdate=Carbon::parse($Acc->Company_Account_Validity);
            $current=Carbon::now();
            if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){
                return redirect('Suspend');
            }   
            // $input=app_access_tbl::all();
            $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();

            $input=app_access_tbl::paginate(6);
            // dd($input);
            return view('SuperAdmin/Permission/Permission')->with(['input'=>$input,'company'=>$company]);
        }
    }

}
