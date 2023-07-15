<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\company_master_tbl;
use App\Models\event_tbl;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Custom_Service_Data_tbl;
use Illuminate\Http\Request;

class custom_data_input extends Controller
{
    public function check(){

        if(Auth::user()->User_Role==1){

            $input=company_master_tbl::where('Company_ID','>=',2)->get();

            return view('/SuperAdmin/Inputs/Custom_data_input')->with(['input'=>$input]);
        }
        else{
            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        $accdate=Carbon::parse($Acc->Company_Account_Validity);
        $current=Carbon::now();
            if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){

                return redirect('Suspend');

            }
            $input=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();

            return view('/Admin/Inputs/Admin_customdatainput')->with(['input'=>$input]);
        }
    }
    public function show(){
        if(Auth::user()->User_Role==1){

            // $show=Custom_Service_Data_tbl::all();
            $show=Custom_Service_Data_tbl::paginate(6);
            $select=company_master_tbl::all();
           
            return view('SuperAdmin/Custom_data_service')->with(['show'=>$show,'select'=>$select]);
        }
        else{

            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        $accdate=Carbon::parse($Acc->Company_Account_Validity);
        $current=Carbon::now();
            if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){

                return redirect('Suspend');

            }
            $show=Custom_Service_Data_tbl::where('Company_ID','=',Auth::user()->Company_ID)->paginate(6);
            // $show=Custom_Service_Data_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            $select=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            
            return view('Admin/Company_custom_data_service')->with(['show'=>$show,'select'=>$select]);
        }
    }
    public function input(Request $request ){

        $input=new Custom_Service_Data_tbl();
        $input->Custom_Service_Name=$request->input('Custom_Service_Name');
        $input->Company_ID=$request->input('Company_ID');
        $input->Service_Data_Pull_Method=$request->input('Service_Data_Pull_Method');
        $input->Service_Data_Header=$request->input('Service_Data_Header');
        $input->Service_Data_Request_Content=$request->input('Service_Data_Request_Content');
        $input->Cron_Method=$request->input('Cron_Method');
        $input->Custom_API_URL=$request->input('Custom_API_URL');
        $input->created_at = Carbon::now()->tz('Asia/Kolkata');
        $input->save();
        
        $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        
        $user=User::where('Company_ID','=',$company->Company_ID)->first();

        $event= new event_tbl();
        $event->Company_ID=$request->input('Company_ID');
        $event['Event_Log']=json_encode("'Company': '[$company->Company_Name]' ,"." 'User Name': '[$user->name]' ,"." 'Action' : [Insert]");
        $event->save();


        if(Auth::user()->User_Role==1){
            return redirect('Custom-Data-Service');
        }
        else{
            return redirect('Company-Custom-Data-Service');
        }
    }
}
