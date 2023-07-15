<?php

namespace App\Http\Controllers;

use App\Models\company_master_tbl;
use App\Models\Program_Master_tbl;
use App\Models\Program_Page_tbl;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class program_input extends Controller
{
    public function check(){
        if(Auth::user()->User_Role==1){

            $input=company_master_tbl::where('Company_ID','>=',2)->get();
            return view('SuperAdmin/Inputs/Program_input')->with(['input'=>$input]);
        }
        else{
            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
            if($Acc->Company_Account_Suspend==0){

                return redirect('Suspend');

            }
            $input=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            return view('Admin/Inputs/Admin_programinput')->with(['input'=>$input]);
        }
    }
    Public function input(Request $request){

        $select=new Program_Master_tbl();
        $select->Company_ID=$request->input('Company_ID');
        $select->Program_Name=$request->input('Program_Name');
        $select->State=$request->input('State');
        $select->created_at=Carbon::now()->tz('Asia/Kolkata');
        $select->save();
        if(Auth::user()->User_Role==1){
            return redirect('Program');
        }
        else{
            
            return redirect('Company-Program');
        }
    }
    public function show(){
        if(Auth::user()->User_Role==1){

            // $show=Program_Master_tbl::all();
            
            $show=Program_Master_tbl::paginate(6);
            // $page=DB::table('program_master_tbls')->paginate(6);
            // dd($page);
            $company=company_master_tbl::where('Company_ID','>=',2)->get();

            return view('SuperAdmin/Program')->with(['show'=>$show,'company'=>$company]);
        }
        else{
            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        $accdate=Carbon::parse($Acc->Company_Account_Validity);
        $current=Carbon::now();
            if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){
                return redirect('Suspend');
            }
            $show=Program_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->paginate(6);
            // $pro=Program_Master_tbl::all();
            // dd($page);
            // $page=DB::table('program_master_tbls')->paginate(6);
            // $show=Program_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
           
          
            $see=array();
            $check=DB::table('program__page_tbls')->get();
            for($i=0;$i<sizeof($show);$i++){
                if(@$check[$i]->Program_ID!=@$show[$i]->Program and $show[$i]->State==0){
                    array_push($see,$show[$i]->Program_ID);
                    // dump(!empty($show[$i]->Program_ID));
                }
            }
            
            // dd($show);
            
            return view('Admin/Company_program')->with(['show'=>$show,'company'=>$company,'see'=>$see]);
        }
    }
}
