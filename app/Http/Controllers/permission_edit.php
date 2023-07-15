<?php

namespace App\Http\Controllers;

use App\Models\app_access_tbl;
use App\Models\company_master_tbl;
use App\Models\role_master_tbl;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Error;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class permission_edit extends Controller
{
   public function edit($did)
   {
      
      $select=app_access_tbl::where('Access_ID','=',$did)
      ->first();
      $user=User::where('Company_ID','>=',2)->where('Access_ID','=',$did)->get();
      $nonuser=User::where('Company_ID','>=',2)->get();
      $input=company_master_tbl::where('Company_ID','=',$select->Company_ID)->get();
      // dd($user);

      return view('SuperAdmin/Crud/edit_permission')->with(['select'=>$select,'input'=>$input,'user'=>$user,'nonuser'=>$nonuser]);

   }

   public function Update(Request $request,$did){

      $select=app_access_tbl::where('Access_ID',$did)
          ->first();

          $select->Company_ID=$request->input('Company_ID');
          $select->Access_Description=$request->input('Access_Description');
          $select->SuperAdmin_Dashboard=$request->has('SuperAdmin_Dashboard');
          $select->Dashboard=$request->has('Dashboard');
          $select->User_Manage=$request->has('User_Manage');
          $select->Device_Manage=$request->has('Device_Manage');
          $select->Program_Manage=$request->has('Program_Manage');
          $select->DataService_Manage=$request->has('DataService_Manage');
          $select->DataPublish_Manage=$request->has('DataPublish_Manage');
          $select->Role_manage=$request->has('Role_manage');
          $select->Access_Name=$request->input('Access_Name');
          $select->Access_Manage=$request->has('Access_Manage');
          $select->updated_at=Carbon::now()->tz('Asia/Kolkata');
      $select->save();


      
      return redirect('Permission')->with(['success'=>'Updated Successfully!!']);
  }

  public function Delete($did){

      $select=app_access_tbl::find($did);
      $role = role_master_tbl::where('Role_ID','=',$did)->first();
      $role->delete();
      
      $input = User::where('Access_ID','=',$did)->get();
        for ($i=0; $i <sizeof($input) ; $i++) { 
            $input[$i]->Access_ID=null;
            $input[$i]->save();
        }

      $select->delete();
      $select->deleted_at=Carbon::now()->tz('Asia/Kolkata');
      $select->save();

      return redirect('Permission');
  }
  public function Restore($did){

   app_access_tbl::withTrashed()->find($did)->restore();
   role_master_tbl::withTrashed()->find($did)->restore();
   return redirect('Permission-trash');

  }

  public function Bin(){

      $input=app_access_tbl::onlyTrashed()->get();
      $company=company_master_tbl::all();

      return view('SuperAdmin/Trash/Permission_bin')->with(['input' => $input,'company'=>$company]);
  } 

  public function Deleteforever($did){

   app_access_tbl::withTrashed()->find($did)->forceDelete();
   role_master_tbl::withTrashed()->find($did)->forceDelete();

   return redirect('Permission-trash');

  }
}
