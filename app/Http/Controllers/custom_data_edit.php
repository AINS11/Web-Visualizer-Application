<?php

namespace App\Http\Controllers;

use App\Models\company_master_tbl;
use App\Models\event_tbl;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Custom_Service_Data_tbl;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class custom_data_edit extends Controller
{
    public function edit($did){
        if(Auth::user()->User_Role==1){

            $input=Custom_Service_Data_tbl::find($did);
            $select=company_master_tbl::where('Company_ID','>=',2)->get();
            return view('SuperAdmin/Crud/edit_customservice')->with(['input'=>$input,'select'=>$select]);
        }
        else{
            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
            $accdate=Carbon::parse($Acc->Company_Account_Validity);
            $current=Carbon::now();
                if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){
    
                    return redirect('Suspend');
    
                }

            $input=Custom_Service_Data_tbl::find($did);
            $select=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            return view('SuperAdmin/Crud/edit_customservice')->with(['input'=>$input,'select'=>$select]);
        }
    }

    public function update(Request $request, $did){

        $input=Custom_Service_Data_tbl::find($did);
        $input->Company_ID=$request->input('Company_ID');
        $input->Custom_Service_Name=$request->input('Custom_Service_Name');
        $input->Service_Data_Pull_Method=$request->input('Service_Data_Pull_Method');
        $input->Service_Data_Header=$request->input('Service_Data_Header');
        $input->Service_Data_Request_Content=$request->input('Service_Data_Request_Content');
        $input->Cron_Method=$request->input('Cron_Method');
        $input->Custom_API_URL=$request->input('Custom_API_URL');
        $input->updated_at = Carbon::now()->tz('Asia/Kolkata');
        $input->save();

        $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        
        $user=User::where('Company_ID','=',$company->Company_ID)->first();

        $event= new event_tbl();
        $event->Company_ID=$request->input('Company_ID');
        $event['Event_Log']=json_encode("'Company': '[$company->Company_Name]' ,"." 'User Name': '[$user->name]' ,"." 'Action' : [Edit]");
        $event->save();

        if(Auth::user()->User_Role==1){
            return redirect('Custom-Data-Service');
        }
        else{
            return redirect('Company-Custom-Data-Service')->with(['success'=>'Updated Successfully!!']);
        }
    }

    public function delete($did){

        $delete=Custom_Service_Data_tbl::find($did);
        $delete->delete();
        $delete->deleted_at=Carbon::now()->tz('Asia/Kolkata');
        $delete->save();

        $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        
        $user=User::where('Company_ID','=',$company->Company_ID)->first();

        $event= new event_tbl();
        $event->Company_ID=$company->Company_ID;
        $event['Event_Log']=json_encode("Company: [$company->Company_Name] "." User Name: [$user->name] "." Action : [Deleted]");
        $event->save();
         
        if(Auth::user()->User_Role==1){
            return redirect('Custom-Data-Service');
        }
        else{
            return redirect('Company-Custom-Data-Service')->with(['delete'=>'Deleted Successfully!!']);
        }
    }

    public function bin(){
        if(Auth::user()->User_Role==1){

            $input=Custom_Service_Data_tbl::onlyTrashed()->get();
            
            return view('SuperAdmin/Trash/Custom_service_bin')->with(['input'=>$input]);
        }
        else{
            $input=Custom_Service_Data_tbl::onlyTrashed()->where('Company_ID','=',Auth::user()->Company_ID)->get();
            
            return view('Admin/Trash/Admin_customdatabin')->with(['input'=>$input]);
        }
    }

    public function restore($did){
        Custom_Service_Data_tbl::withTrashed()->find($did)->restore();
        if(Auth::user()->User_Role==1){
            return redirect('Custom-Service-trash');
        }
        else{
            return redirect('Admin-Custom-Service-trash');
        }
    }

    public function deleteforever($did){
        Custom_Service_Data_tbl::withTrashed()->find($did)->forceDelete();
        if(Auth::user()->User_Role==1){
            return redirect('Custom-Service-trash');
        }
        else{
            return redirect('Admin-Custom-Service-trash');
        }
    }

}
