<?php

namespace App\Http\Controllers;

use App\Models\serviceManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Throwable;
use App\Models\app_access_tbl;
use App\Models\User;
use Error;
use Illuminate\Support\Facades\Auth;

class companyuseredit extends Controller
{
    public function Edit($did){

        $select=User::where('name','=',$did)->first();
        $access=app_access_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
        
        return view('Admin/Crud/admin_edit')->with(['select'=>$select,'access'=>$access]) ;
    }
    public function Update(Request $request,$did){

        $input=User::find($did);
        $input->name=$request->input('name');
        $input->phone=$request->input('phone');
        $input->User_Role=$request->input('Role');
        $input->Access_ID=$request->input('Role');
        $input->User_Description=$request->input('Description');
        $input->updated_at = Carbon::now()->tz('Asia/Kolkata');

        if(empty($request->input('password'))){
            
        }
        else{
            $input->password=$request->input('password');
        }

        $input->save();
        
        return redirect('Company-User-Manage')->with(['success'=>'Updated Successfully!!']);;
    }

    public function Delete($did){

        $input=User::find($did);
        $input->delete();
        $input->deleted_at=Carbon::now()->tz('Asia/Kolkata');

        $input->save();

        return redirect('Company-User-Manage')->with(['delete'=>'Successfully Deleted!!']);
    }

    public function Deleteforever($did){

        User::withTrashed()->find($did)->forceDelete();


        return redirect('Admin-Company-Trash');

    }

    public function Restore($did){

        user::withTrashed()->find($did)->restore();
        
        return redirect('Admin-Company-Trash');
    }

    public function Bin(){

        $input = User::where('Company_ID','=',Auth::user()->Company_ID)->onlyTrashed()->get();
        return view('Admin/Trash/Admin_companybin')->with(['input' => $input]);
    
    }
}
