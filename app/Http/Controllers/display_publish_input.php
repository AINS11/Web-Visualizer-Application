<?php

namespace App\Http\Controllers;

use App\Models\company_master_tbl;
use App\Models\Device_Master_tbl;
use App\Models\event_tbl;
use App\Models\live_device_tbl;
use Carbon\Carbon;
use App\Models\Program_Master_tbl;
use App\Models\Publish_Data_Master_tbl;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;



use Illuminate\Http\Request;

class display_publish_input extends Controller
{
    public function check(){

        if(Auth::user()->User_Role==1){

            $company=company_master_tbl::where('Company_ID','>=',2)->get();
            $device=Device_Master_tbl::all();
            $program=Program_Master_tbl::all();
            return view('SuperAdmin/Inputs/Display_publish_input')->with(['device'=>$device,'company'=>$company,'program'=>$program]);
        }
        else{
            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        $accdate=Carbon::parse($Acc->Company_Account_Validity);
        $current=Carbon::now();
            if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){

                return redirect('Suspend');

            }
            $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            $device=Device_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            $program=Program_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
           
           
            return view('Admin/Inputs/Admin_publishinput')->with(['device'=>$device,'company'=>$company,'program'=>$program]);
        }
    
    }

    public function input(Request $request){

        $input= new Publish_Data_Master_tbl();
        $input->Device_ID=$request->input('Device_ID');
        $input->Company_ID=$request->input('Company_ID');
        $input->Program_ID=$request->input('Program_ID');
        $input->created_at=Carbon::now()->tz('Asia/Kolkata');
        $input->save();

        $live=new live_device_tbl();
        $live->Company_ID=$request->input('Company_ID');
        $live->Device_ID=$request->input('Device_ID');
        $input->created_at=Carbon::now()->tz('Asia/Kolkata');
        $live->Device_Status=1;
        $live->save();

        $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        
        $user=User::where('Company_ID','=',$company->Company_ID)->first();

        $event= new event_tbl();
        $event->Company_ID=$request->input('Company_ID');
        $event['Event_Log']=json_encode("Company: [$company->Company_Name] "." User Name: [$user->name] "." Action : [Insert]");
        $event->save();

        if(Auth::user()->User_Role==1){
            return redirect('Display-publish');
        }
        else{
            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        $accdate=Carbon::parse($Acc->Company_Account_Validity);
        $current=Carbon::now();
            if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){

                return redirect('Suspend');

            }
            return redirect('Company-Publish');
        }
    }

    public function show(){

        if(Auth::user()->User_Role==1){
            // $input=Publish_Data_Master_tbl::all();
            $input=Publish_Data_Master_tbl::paginate(6);
            $company=company_master_tbl::where('Company_ID','>=',2)->get();
            $device=Device_Master_tbl::all();
            $program=Program_Master_tbl::all();
            return view('SuperAdmin/Data_publish')->with(['input'=>$input,'device'=>$device,'company'=>$company,'program'=>$program]);
        }
        else{
            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        $accdate=Carbon::parse($Acc->Company_Account_Validity);
        $current=Carbon::now();
            if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){
                return redirect('Suspend');
            }
            // $input=Publish_Data_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            $input=Publish_Data_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->paginate(6);
            $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            $device=Device_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            $program=Program_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            return view('Admin/Company_publish')->with(['input'=>$input,'device'=>$device,'company'=>$company,'program'=>$program]);
        }
    }
}
