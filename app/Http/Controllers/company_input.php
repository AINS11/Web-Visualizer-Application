<?php

namespace App\Http\Controllers;

use App\Models\company_master_tbl;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class company_input extends Controller
{
    public function companyinput(Request $request ){
        
        $attributes = request()->validate([
            'Company_Name'=>['required','max:25','min:3'],
            'Company_Email'=>'required|email|unique:company_master_tbls',
        ]);
        if ($attributes) {
            $input=new company_master_tbl;
            $user=new User;
            
            $input->Company_Name=$request->input('Company_Name');
            $user->name=$request->input('Company_Name');

            
            
            $input->Company_Email=$request->input('Company_Email');
            $user->email=$request->input('Company_Email');


            $input->Company_Contact_No=$request->input('Company_Contact_No');
            $user->phone=$request->input('Company_Contact_No');
            
            $input->Company_Address=$request->input('Company_Address');
            $user->location=$request->input('Company_Address');

            $input['Company_Token']=Str::uuid();
            $user['Uuid']=Str::uuid();
            
            $input->Company_LAT=$request->input('Company_Latitude');

            $input->Company_Password=Hash::make($request->input('Company_Password'));
            $user->password=$request->input('Company_Password');
            
            $input->Company_LONG=$request->input('Company_Longitude');

            $input->created_at = Carbon::now()->tz('Asia/Kolkata');
            $user->created_at = Carbon::now()->tz('Asia/Kolkata');

            $user->User_Role=2;
            $user->User_Removable=0;

            if($request->input('Company_Account_Expiry')==0){
                $date=Carbon::createFromDate(2050,12,31,null);
                $input->Company_Account_Validity = $date;
                $input->Company_Account_Suspend=1;
            }
            else{
                $input->Company_Account_Validity=$request->input('Company_Account_Validity');
                $input->Company_Account_Suspend=0;
            }
            $input->save();

            $company=company_master_tbl::where('Company_Name','=',$request->input('Company_Name'))->first();
            
            $user->Company_ID=$company->Company_ID;

            $user->save();

            return redirect('Company-management');
        }
        else{
            return back()->withErrors('Company_Name','Company_Email');
        }
    }
}