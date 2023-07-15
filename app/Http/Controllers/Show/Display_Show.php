<?php

namespace App\Http\Controllers\Show;

use App\Http\Controllers\Controller;
use App\Models\company_master_tbl;
use App\Models\Device_Master_tbl;
use App\Models\live_device_tbl;
use Carbon\Carbon;
use App\Models\Program_Page_tbl;
use App\Models\Program_Template_tbl;
use Illuminate\Support\Facades\DB;
use App\Models\Publish_Data_Master_tbl;
use GrahamCampbell\ResultType\Error;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Display_Show extends Controller
{
    public function show($id)
    {
        $publish = Publish_Data_Master_tbl::where('Publish_ID', '=', $id)->first();
       
        $page = DB::table('program__page_tbls')->where('Program_ID','=',$publish->Program_ID)->first();

        @$template = DB::table('program__page_tbls')->where('Data_Service_ID', $page->Data_Service_ID)->where('Program_ID', $publish->Program_ID)->first();
        
        if(@$template==false){
            return view("errors/Page")->with(['template'=>$template]);
        }

        return view("WEB/vertaxis")->with(['publish' => $publish, 'template' => $template, 'page' => $page]);
    }

    public function device($id){

        $publish = Publish_Data_Master_tbl::where('Publish_ID', '=', $id)->first();
        // $page = DB::select('select * from program__page_tbls where Program_ID = ?', [$publish->Program_ID]);
        $page = DB::table('program__page_tbls')->where('Program_ID','=',$publish->Program_ID)->first();
        //$template=DB::select('select * from program__page_tbls where Data_Service_ID = ?', [$page[0]->Data_Service_ID]);    
        @$template = DB::table('program__page_tbls')->where('Data_Service_ID', $page->Data_Service_ID)->where('Program_ID', $publish->Program_ID)->first();
        
        if(@$template==false){
            return view("errors/Page")->with(['template'=>$template]);
        }
        // DB::table('live_device_tbls')->where('Company_ID', '=',$publish->Company_ID)->where('Device_ID', '=', $publish->Device_ID)->update(['Device_Status' => 0, 'Device_Comm_Last_Event_on' => Carbon::now()->tz('Asia/Kolkata')]);
       
        return view("WEB/Framelive")->with(['publish' => $publish, 'template' => $template, 'page' => $page]);
    }
    
    public function dash()
    {
        if (Auth::user()->User_Role >= 2) {
            $Acc = company_master_tbl::where('Company_ID', '=', Auth::user()->Company_ID)->first();
            $accdate = Carbon::parse($Acc->Company_Account_Validity);
            $current = Carbon::now();
            if ($Acc->Company_Account_Suspend == 0 or $current->gt($accdate)) {
                return redirect('Suspend');
            }

            $publish = Publish_Data_Master_tbl::where('Company_ID', '=', Auth::user()->Company_ID)->get();
            $count = Publish_Data_Master_tbl::where('Company_ID', '=', Auth::user()->Company_ID)->count();
            $display = Device_Master_tbl::where('Company_ID', '=', Auth::user()->Company_ID)->get();
            $dis=array();
            for($i=0;$i<sizeof($publish);$i++){
                for ($j=0; $j < sizeof($display) ; $j++) {    
                    if($publish[$i]->Device_ID==$display[$j]->Device_ID){
                        array_push($dis,$display[$j]->Device_Name);
                    }    
                }
            }

            $live = DB::table('live_device_tbls')->where('Company_ID', '=', Auth::user()->Company_ID)->get();
           
            // $live=live_device_tbl::all();
            $see=array();
            for($i=0; $i<sizeof($live); $i++){
                array_push($see,$live[$i]);
            }

            // dd($see);
            return view('Admin/dashboard')->with(['publish' => $publish, 'count' => $count, 'dis' => $dis, 'display' => $display,'see'=>$see]);
        } else {
            $publish = Publish_Data_Master_tbl::all();
            $company= company_master_tbl::all();
            
            $comp=array();
            for($i=0;$i<sizeof($publish);$i++){
                for ($j=0; $j < sizeof($company) ; $j++) {    
                    if($publish[$i]->Company_ID==$company[$j]->Company_ID){
                        array_push($comp,$company[$j]->Company_Name);
                    }    
                }
            }
            $count = Publish_Data_Master_tbl::count();
            $display = Device_Master_tbl::all();
            $live = DB::table('live_device_tbls')->where('Company_ID', '>=', 2)->get();
           

            $see=array();
            for($i=0; $i<sizeof($live); $i++){
                array_push($see,$live[$i]);
            }
            return view('dashboard')->with(['publish' => $publish, 'count' => $count, 'display' => $display,'comp'=>$comp,'see'=>$see]);
        }
    }
    public function user_dash()
    {
        $Acc = company_master_tbl::where('Company_ID', '=', Auth::user()->Company_ID)->first();
        $accdate = Carbon::parse($Acc->Company_Account_Validity);
        $current = Carbon::now();
        if ($Acc->Company_Account_Suspend == 0 or $current->gt($accdate)) {

            return redirect('Suspend');
        }

        $publish = Publish_Data_Master_tbl::where('Company_ID', '=', Auth::user()->Company_ID)->get();
        $count = Publish_Data_Master_tbl::where('Company_ID', '=', Auth::user()->Company_ID)->count();
        $display = Device_Master_tbl::where('Company_ID', '=', Auth::user()->Company_ID)->get();

        $dis=array();
        for($i=0;$i<sizeof($publish);$i++){
            for ($j=0; $j < sizeof($display) ; $j++) {    
                if($publish[$i]->Device_ID==$display[$j]->Device_ID){
                    array_push($dis,$display[$j]->Device_Name);
                }    
            }
        }

        $live = DB::table('live_device_tbls')->where('Company_ID', '=', Auth::user()->Company_ID)->get();

        $see=array();
            for($i=0; $i<sizeof($live); $i++){
                array_push($see,$live[$i]);
            }

        return view('User/dashboard')->with(['publish' => $publish, 'count' => $count, 'display' => $display, 'live' => $live,'dis'=>$dis,'see'=>$see]);
    }
}
