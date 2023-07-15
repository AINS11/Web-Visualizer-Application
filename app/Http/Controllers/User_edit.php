<?php

namespace App\Http\Controllers;

use App\Models\app_access_tbl;
use App\Models\company_master_tbl;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class User_edit extends Controller
{
    public function Edit($did)
    {
        $edit=User::find($did);        
        $access=app_access_tbl::where('Company_ID','=',$edit->Company_ID)->orwhere('Access_ID','=','3')->get();
        return view('SuperAdmin/Crud/edit_user')->with(['edit' => $edit,'access'=>$access]);
    }

   
    public function  Update(Request $request, $did)
    {
        
        $attributes = request()->validate([
            'name'=>['required','max:15','min:3'],
            'phone'=>'max:10',
            'email'=>'required|email',
        ]);
        if($attributes){
            $input = User::where('id', $did)
                ->first(); 
                $input->name = $request->input('name');
                $input->email = $request->input('email');
                $input->User_Role = $request->input('Role');
                $input->Access_ID = $request->input('Role');
                $input->phone = $request->input('phone');
                if($input->User_Role==2){

                    $input->User_Removable=0;
                }
                else{
                    
                    $input->User_Removable=1;
                }
                $input->updated_at=Carbon::now()->tz('Asia/Kolkata');
                $check=company_master_tbl::where('Company_ID','=',$input->Company_ID)->first();

                // Log::info("Company: [$check->Company_Name]"." $input->name"." updated at"." $input->updated_at");
                
                if(empty($request->input('password'))){
            
                }
                else{
                    $input->password=$request->input('password');
                }
                
            $input->save();
            return redirect('user-management');
        }
         return back()->withErrors('name','email','phone');
    }

    public function Delete($did)
    {

        $input = User::find($did);
        $input->delete();
        $input->deleted_at=Carbon::now()->tz('Asia/Kolkata');
        $input->save();

        return redirect('user-management');
    }

    public function Bin()
    {

        $input = User::onlyTrashed()->get();
        $company= company_master_tbl::all();

        return view('SuperAdmin/Trash/Bin')->with(['input' => $input,'company'=>$company]);
    }

    public function Deleteforever($did)
    {

        User::withTrashed()->find($did)->forceDelete();

        return redirect('trash');
    }

    public function Restore($did)
    {
        User::withTrashed()->find($did)->restore();
          return redirect('trash');
    }
}
