<?php

namespace App\Http\Controllers;

use App\Models\app_access_tbl;
use App\Models\company_master_tbl;
use App\Models\Custom_Service_Data_tbl;
use App\Models\Data_Service_Master_tbl;
use App\Models\Device_Master_tbl;
use App\Models\live_device_tbl;
use App\Models\Program_Master_tbl;
use App\Models\Publish_Data_Master_tbl;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class Company_edit extends Controller
{
  public function Edit($did)
  {
    $input = company_master_tbl::where('Company_ID', $did)->first();
    $check=explode(" ",$input->Company_Account_Validity);

    return view('SuperAdmin/Crud/edit_company', ['input' => $input,'check'=>$check[0]]);
  
  }

  public function Update(Request $request, $did)
  {
    
    $input = company_master_tbl::find($did);
    $user= User::where('Company_ID',$input->Company_ID)->where('User_Role','<=',2)->first();
    // dd($user);

    if($request->input('Company_Account_Expiry')==0){
      $date=Carbon::createFromDate(2050,12,31,null);
      $input->Company_Account_Validity = $date;
      $input->Company_Account_Suspend = $request->input('Suspend');
      $input->Company_Contact_No = $request->input('phone');
      $input->updated_at = Carbon::now()->tz('Asia/Kolkata');
    }
    else{
      $input->Company_Account_Validity = $request->input('Company_Account_Validity');
      $input->Company_Account_Suspend = $request->input('Suspend');
      $input->Company_Contact_No = $request->input('phone');
      $input->updated_at = Carbon::now()->tz('Asia/Kolkata');
    }
    $input->Company_Name=$request->input('Company_Name');
    $input->Company_Email=$request->input('Company_Email');
    $input->Company_Contact_No=$request->input('Company_Contact_No');
    $input->Company_Address=$request->input('Company_Address');


    $user->name=$request->input('Company_Name');
    $user->email=$request->input('Company_Email');
    $user->phone=$request->input('Company_Contact_No');

    $user->save();


    $input->save();


    return redirect('Company-management')->with(['success'=>'Updated Successfully!!']);
  }

  public function Delete($did)
  {
    $input = company_master_tbl::find($did);
    
    $user =User::where('Company_ID','=',$did)->get();
    $access=app_access_tbl::where('Company_ID','=',$did)->get();
    $publish=Publish_Data_Master_tbl::where('Company_ID','=',$did)->get();
    $device=Device_Master_tbl::where('Company_ID','=',$did)->get();
    $data=Data_Service_Master_tbl::where('Company_ID','=',$did)->get();
    $program=Program_Master_tbl::where('Company_ID','=',$did)->get();
    $custom=Custom_Service_Data_tbl::where('Company_ID','=',$did)->get();
    $live=DB::table('live_device_tbls')->where('Company_ID','=',$did)->get();
    
    for ($i=0; $i <sizeof($data) ; $i++) { 
      $data[$i]->forceDelete();
    }
    for ($i=0; $i <sizeof($program) ; $i++) { 
      $program[$i]->forceDelete();
    } 
    for ($i=0; $i <sizeof($custom) ; $i++) { 
      $custom[$i]->forceDelete();
    } 
    for ($i=0; $i <sizeof($user) ; $i++) { 
      if($user[$i]->User_Role==2){
        $user[$i]->Delete();
      }
      else{
        $user[$i]->forceDelete();
      }
    } 
    for ($i=0; $i <sizeof($device) ; $i++) { 
      $device[$i]->forceDelete();
    } 
    for ($i=0; $i <sizeof($access) ; $i++) { 
      $access[$i]->forceDelete();
    } 
    for ($i=0; $i <sizeof($publish) ; $i++) { 
      $publish[$i]->forceDelete();
    }
    for ($i=0; $i <sizeof($live) ; $i++) { 
      DB::table('live_device_tbls')->where('Company_ID','=',$live[$i]->Company_ID)->delete();
    } 

    $input->delete();
    $input->deleted_at=Carbon::now()->tz('Asia/Kolkata');
    $input->save();

    return redirect('Company-management')->with(['delete'=>'Deleted Successfully!!']);
  }
  public function Bin()
  {
    $input = company_master_tbl::onlyTrashed()->get();

    return view('SuperAdmin/Trash/Company_bin')->with(['input' => $input]);
  }

  public function Deleteforever($did)
  {
    company_master_tbl::withTrashed()->find($did)->forceDelete();
    return redirect('Company-trash');
  }

  public function Restore($did)
  {
    company_master_tbl::withTrashed()->find($did)->restore();
    User::withTrashed()->where('Company_ID','=',$did)->restore();

    return redirect('Company-trash');
  }
}
