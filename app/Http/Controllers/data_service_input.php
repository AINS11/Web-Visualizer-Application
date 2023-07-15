<?php

namespace App\Http\Controllers;

use App\Models\company_master_tbl;
use App\Models\event_tbl;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Data_Service_Master_tbl;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

use App\Models\Service_Type_tbl;


use Illuminate\Http\Request;

class data_service_input extends Controller
{
    public function check(){
        if(Auth::user()->User_Role==1){         
            $input=Service_Type_tbl::all();
            $select=company_master_tbl::where('Company_ID','>=',2)->get();
            return view('SuperAdmin/Inputs/Data_service_input')->with(['input'=>$input,'select'=>$select]);
        }
       else{
            $input=Service_Type_tbl::all();
            $select=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            return view('Admin/Inputs/Admin_dataservice')->with(['input'=>$input,'select'=>$select]);
        }
    }

    public function input(Request $request){

        $input= new Data_Service_Master_tbl();
        $input->Service_Name=$request->input('Service_Name');

        if($request->input('Service_Input_Type')==1){

            $xmldata = simplexml_load_string($request->input('Service_Data'));
            $jsonArray = $this->XML($xmldata);
            $input->Service_Data= json_encode($jsonArray,JSON_PRETTY_PRINT);
        }
        else{
            $input->Service_Data=$request->input('Service_Data');
        }

        $input->Company_ID=$request->input('Company_ID');
        $input->Service_Input_Type=$request->input('Service_Input_Type');
        $input->Service_Token=Str::uuid();
        $input->created_at = Carbon::now()->tz('Asia/Kolkata');

        $input->save();

        $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();

        $user=User::where('Company_ID','=',$company->Company_ID)->first();
        $event= new event_tbl();
        $event->Company_ID=$request->input('Company_ID');
        $event['Event_Log']=json_encode("'Company': '[$company->Company_Name]' ,"." 'User Name': '[$user->name]' ,"." 'Action' : [Insert]");
        $event->save();


        if(Auth::user()->User_Role==1){
            return redirect('Data-service-management');
        }
        else{
            return redirect('Company-Data-Service');
        }
    }
    public function show(){
        if(Auth::user()->User_Role==1){
            
            // $input=Data_Service_Master_tbl::all();
            $input=Data_Service_Master_tbl::paginate(6);
            $select=company_master_tbl::where('Company_ID','>=',2)->get();
            $data=Service_Type_tbl::all();
            return view('SuperAdmin/Data_service_management')->with(['input'=>$input,'select'=>$select,'data'=>$data]);
        }
        else{ 
            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
            $accdate=Carbon::parse($Acc->Company_Account_Validity);
            $current=Carbon::now();
                if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){

                    return redirect('Suspend');
                }
            // $input=Data_Service_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            $input=Data_Service_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->paginate(6);
            $select=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            // $users=User::where('Company_ID','=',Auth::user()->Company_ID)->get();
            $data=Service_Type_tbl::all();

            
            return view('Admin/Company_data_service')->with(['input'=>$input,'select'=>$select,'data'=>$data]);
        }
    }
    public function XML($xml){
        $array = array();

        foreach ($xml->children() as $child) {
            $tagName = $child->getName();
            $data = $this->XML($child);
    
            if (!isset($array[$tagName])) {
                $array[$tagName] = $data;
            } else {
                if (!is_array($array[$tagName]) || !isset($array[$tagName][0])) {
                    $array[$tagName] = array($array[$tagName]);
                }
                $array[$tagName][] = $data;
            }
        }
    
        if (empty($array)) {
            $array = (string)$xml;
        }
    
        return $array;
    }
}
