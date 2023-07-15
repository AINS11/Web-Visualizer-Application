<?php

namespace App\Http\Controllers;

use App\Models\company_master_tbl;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Program_Master_tbl;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class program_edit extends Controller
{
    public function edit($did){
        if(Auth::user()->User_Role==1){

            $input=Program_Master_tbl::find($did);
            $company=company_master_tbl::where('Company_ID','>=',2)->get();
            $user=User::where('Company_ID','=',Auth::user()->Company_ID)->get();
            // dd($company);
            return view('SuperAdmin/Crud/edit_program')->with(['input'=>$input,'company'=>$company,'user'=>$user]);
        }
        else{
            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        $accdate=Carbon::parse($Acc->Company_Account_Validity);
        $current=Carbon::now();
            if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){

                return redirect('Suspend');

            }
            $input=Program_Master_tbl::find($did);
            $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            
            return view('SuperAdmin/Crud/edit_program')->with(['input'=>$input,'company'=>$company]);
        }
    }
    public function update(Request $request, $did){
        $select=Program_Master_tbl::find($did);
        $select->Program_Name=$request->input('Program_Name');
        $select->Company_ID=$request->input('Company_ID');
        $select->State=$request->input('State');
        $select->updated_at=Carbon::now()->tz('Asia/Kolkata');
        $select->save();
        if(Auth::user()->User_Role==1){

            return redirect('Program');
        }
        else{
            return redirect('Company-Program')->with(['success'=>'Updated Successfully!!']);
        }
    }
    public function delete($did){
        $input=Program_Master_tbl::find($did);
        $input->delete();
        $input->deleted_at=Carbon::now()->tz('Asia/Kolkata');
        $input->save();

        if(Auth::user()->User_Role==1){

            return redirect('Program');
        }
        else{
            return redirect('Company-Program')->with(['delete'=>'Deleted Successfully!!']);
        }
    }
    public function bin(){

        if(Auth::user()->User_Role==1){

            $input = Program_Master_tbl::onlyTrashed()->get();
            $company=company_master_tbl::where('Company_ID','>=',2)->get();
            return view('SuperAdmin/Trash/Program_bin')->with(['input' => $input,'company'=>$company]);
        }
        else{

            $input = Program_Master_tbl::onlyTrashed()->where('Company_ID','=',Auth::user()->Company_ID)->get();
            $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            return view('Admin/Trash/Admin_programbin')->with(['input' => $input,'company'=>$company]);
        }
    }

    public function restore($did){

        Program_Master_tbl::withTrashed()->find($did)->restore();
        if(Auth::user()->User_Role==1){

            return redirect('Program-trash');
        }
        else{
            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        $accdate=Carbon::parse($Acc->Company_Account_Validity);
        $current=Carbon::now();
            if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){

                return redirect('Suspend');

            }
            return redirect('Admin-Program-Bin');
        }

    }
    public function deleteforever($did){

        Program_Master_tbl::withTrashed()->find($did)->forceDelete();

        if(Auth::user()->User_Role==1){

            return redirect('Program-trash');
        }
        else{
            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        $accdate=Carbon::parse($Acc->Company_Account_Validity);
        $current=Carbon::now();
            if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){

                return redirect('Suspend');

            }
            return redirect('Admin-Program-Bin');
        }
    }
}
