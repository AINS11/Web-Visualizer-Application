<?php

namespace App\Http\Controllers;

use App\Models\company_master_tbl;
use App\Models\Device_Master_tbl;
use App\Models\event_tbl;
use App\Models\live_device_tbl;
use Carbon\Carbon;
use App\Models\Program_Master_tbl;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Publish_Data_Master_tbl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class display_publish_edit extends Controller
{
    public function edit($did){

        if(Auth::user()->User_Role==1){

            $input=Publish_Data_Master_tbl::find($did);
            $company=company_master_tbl::where('Company_ID','>=',2)->get();
            $device=Device_Master_tbl::all();
            $program=Program_Master_tbl::all();
            return view('SuperAdmin/Crud/edit_displaypublish')->with(['input'=>$input,'device'=>$device,'company'=>$company,'program'=>$program]);
        }
        else{
            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        $accdate=Carbon::parse($Acc->Company_Account_Validity);
        $current=Carbon::now();
            if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){

                return redirect('Suspend');

            }
            $input=Publish_Data_Master_tbl::find($did);
            $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            $device=Device_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            $program=Program_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            return view('SuperAdmin/Crud/edit_displaypublish')->with(['input'=>$input,'device'=>$device,'company'=>$company,'program'=>$program]);
        }
    }
    public function update(Request $request,$did){

        $input=Publish_Data_Master_tbl::find($did);
        $input->Device_ID=$request->input('Device_ID');
        $input->Company_ID=$request->input('Company_ID');
        $input->Program_ID=$request->input('Program_ID');
        $input->updated_at=Carbon::now()->tz('Asia/Kolkata');


        $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        
        $user=User::where('Company_ID','=',$company->Company_ID)->first();

        $event= new event_tbl();
        $event->Company_ID=$request->input('Company_ID');
        $event['Event_Log']=json_encode("'Company': '[$company->Company_Name]' ,"." 'User Name': '[$user->name]' ,"." 'Action' : [Edit]");
        $event->save();


        $input->save();
        if(Auth::user()->User_Role==1){
            return redirect('Display-publish');
        }
        else{
            return redirect('Company-Publish')->with(['success'=>'Updated Successfully!!']);
        }
    }

    public function delete($did){

        $input=Publish_Data_Master_tbl::find($did);
        $input->delete();
        $input->deleted_at=Carbon::now()->tz('Asia/Kolkata');
        $input->save();

        DB::table('live_device_tbls')->where('Device_ID','=',$input->Device_ID)->where('Company_ID','=',$input->Company_ID)->delete();
        
        $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        $user=User::where('Company_ID','=',$company->Company_ID)->first();

        $event= new event_tbl();
        $event->Company_ID=$company->Company_ID;
        $event['Event_Log']=json_encode("Company: [$company->Company_Name] "." User Name: [$user->name] "." Action : [Deleted]");
        $event->save();



        if(Auth::user()->User_Role==1){
            return redirect('Display-publish');
        }
        else{
            return redirect('Company-Publish')->with(['delete'=>'Deleted Successfully!!']);
        }
    }

    public function bin(){

        if(Auth::user()->User_Role==1){

            $input = Publish_Data_Master_tbl::onlyTrashed()->get();
            $company=company_master_tbl::where('Company_ID','>=',2)->get();
            $device=Device_Master_tbl::all();
            $program=Program_Master_tbl::all();
            return view('SuperAdmin/Trash/Display_publish_bin')->with(['input'=>$input,'device'=>$device,'company'=>$company,'program'=>$program]);
        }
        else{
                
            $input = Publish_Data_Master_tbl::onlyTrashed()->where('Company_ID','=',Auth::user()->Company_ID)->get();
            $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            $device=Device_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            $program=Program_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            return view('Admin/Trash/Admin_publishbin')->with(['input'=>$input,'device'=>$device,'company'=>$company,'program'=>$program]);
        }
    }

    public function restore($did){

        Publish_Data_Master_tbl::withTrashed()->find($did)->restore();

        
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
            return redirect('Admin-Publish-Bin');
        }

    }
    public function deleteforever($did){

        Publish_Data_Master_tbl::withTrashed()->find($did)->forceDelete();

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
            return redirect('Admin-Publish-Bin');
        }
    }
}
