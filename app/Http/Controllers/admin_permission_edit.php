<?php

namespace App\Http\Controllers;

use App\Models\app_access_tbl;
use App\Models\company_master_tbl;
use App\Models\role_master_tbl;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class admin_permission_edit extends Controller
{
    public function Edit($did)
    {

        $select = app_access_tbl::where('Access_ID', '=', $did)
            ->first();
        $input = User::where('Company_ID', '=', Auth::user()->Company_ID)->where('User_Role','>',2)->where('Access_ID','=',$did)->get();
        $nonselect=User::where('Company_ID', '=', Auth::user()->Company_ID)->where('User_Role','>',2)->get();
        $company = company_master_tbl::where('Company_ID', '=', Auth::user()->Company_ID)->first();
        
        // dd($input);
        // $access = app_access_tbl::all();
        // $arr = array();
        // for ($i = 0; $i < sizeof($access); $i++) {
        //     if ($access[$i]->User_ID != NULL) {
        //         array_push($arr, $access[$i]->User_ID);
        //     }
        // }
        // sort($arr);
        // $see = array();
        // for ($i = 0; $i < sizeof($input); $i++) {   
        //     for ($j = 0; $j < sizeof($input); $j++) {
        //         if ($input[$i]->id == @$arr[$j]) {
        //             array_shift($arr);
        //             break;
        //         }
        //         else{
        //             array_push($see, $input[$i]->id);
        //             break;
        //         }
        //     }
        // }

        return view('Admin/Crud/admin_permissionedit')->with([ 'select' => $select, 'input' => $input, 'company' => $company,'nonselect'=>$nonselect]);
    }

    public function Update(Request $request, $did)
    {
        $select = app_access_tbl::where('Access_ID', $did)
            ->first();
        $select->Company_ID = $request->input('Company_ID');
        // $select->User_ID = $request->input('inputCompany');
        $select->Access_Description = $request->input('Access_Description');
        $select->Dashboard = $request->has('Dashboard');
        $select->User_Manage = $request->has('User_Manage');
        $select->Device_Manage = $request->has('Device_Manage');
        $select->Program_Manage = $request->has('Program_Manage');
        $select->DataService_Manage = $request->has('DataService_Manage');
        $select->DataPublish_Manage = $request->has('DataPublish_Manage');
        $select->Role_manage = $request->has('Role_manage');
        $select->Access_Manage = $request->has('Access_Manage');
        $select->Access_Name=$request->input('Access_Name');
        $select->updated_at = Carbon::now()->tz('Asia/Kolkata');
        $select->save();

      
 
        
        return redirect('Admin-Company-Permission')->with(['success' => 'Updated Successfully!!']);
    }

    public function Delete($did)
    {

        $select = app_access_tbl::where('Access_ID','=',$did)->first();
        $role = role_master_tbl::where('Role_ID','=',$did)->first();
        $role->delete();
        $input = User::where('Access_ID','=',$did)->get();
        for ($i=0; $i <sizeof($input) ; $i++) { 
            $input[$i]->Access_ID=null;
            $input[$i]->save();
        }

        $select->delete(['deleted_at'=>null]);

        $select->deleted_at=Carbon::now()->tz('Asia/Kolkata');
        $select->save();

        return redirect('Admin-Company-Permission')->with(['delete' => 'Deleted Successfully!!']);
    }

    public function Restore($did)
    {
        app_access_tbl::withTrashed()->find($did)->restore();
        role_master_tbl::withTrashed()->find($did)->restore();

        return redirect('Admin-Permission-Bin');
    }

    public function Bin()
    {

        $input = app_access_tbl::where('Company_ID','=',Auth::user()->Company_ID)->onlyTrashed()->get();

        return view('Admin/Trash/Admin_permissionbin')->with(['input' => $input]);
    }

    public function Deleteforever($did)
    {

        app_access_tbl::withTrashed()->find($did)->forceDelete();
        role_master_tbl::withTrashed()->find($did)->forceDelete();

        return redirect('Admin-Permission-Bin');
    }
}
