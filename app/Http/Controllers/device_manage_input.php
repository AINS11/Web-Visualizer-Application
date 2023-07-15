<?php

namespace App\Http\Controllers;

use App\Models\company_master_tbl;
use App\Models\Device_Master_tbl;
use Carbon\Carbon;
use App\Models\Device_Type_tbl;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\File;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;

class device_manage_input extends Controller
{
    public function check(){
        if(Auth::user()->User_Role==1){

            $input=Device_Type_tbl::all();
            $select=company_master_tbl::where('Company_ID','>=',2)->get();
           
            return view('SuperAdmin/Inputs/Device_input')->with(['input'=>$input,'select'=>$select]);
        }
        else{

            $path =  Storage::disk('local')->allFiles();
        
            $input=Device_Type_tbl::all();
            $select=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
           
            $try=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
  

            $matchingFiles = preg_grep('/'.$try->Company_Token.'/', $path);

            $matchingFiles=str_replace('public','../storage',$matchingFiles);
            
            return view('Admin/Inputs/Admin_displayinput')->with(['input'=>$input,'select'=>$select ,'matchingFiles'=>$matchingFiles]);
        }
    }
    public function input(Request $request){
         
        // DB::insert('insert into device_master_tbls (Company_ID, Device_Name,Device_FrameHeight,
        // Device_FrameWidth,Device_Frame_Xpos,Device_Frame_Ypos,Device_Type_ID,Device_Frame_BGColor,
        // Device_Frame_Image_Path,Device_Description) values (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', 
        // [$request->input('Company_ID'), $request->input('Device_Name'), $request->input('Device_FrameHeight'),
        // $request->input('Device_FrameWidth'),$request->input('Device_Frame_Xpos'),$request->input('Device_Frame_Ypos'),
        // $request->input('Device_Type_ID'),$request->input('Device_Frame_BGColor'),$request->input('Device_Frame_Image_Path'),
        // $request->input('Device_Description')]);


        // dd($request->input('Device_Frame_Image_Path'));

        $select=new Device_Master_tbl();
        $select->Company_ID=$request->input('Company_ID');
        $select->Device_Name=$request->input('Device_Name');
        $select->Device_Type_ID=$request->input('Device_Type_ID');
        $select->Device_FrameHeight=$request->input('Device_FrameHeight');
        $select->Device_FrameWidth=$request->input('Device_FrameWidth');
        $select->Device_Frame_Xpos=$request->input('Device_Frame_Xpos');
        $select->Device_Frame_Ypos=$request->input('Device_Frame_Ypos');  
        $select->Device_Cols=$request->input('Device_Cols');
        $select->Device_Rows=$request->input('Device_Rows');
        $select->Device_Frame_BGColor=$request->input('Device_Frame_BGColor');
        $select->Device_Frame_HeadColor=$request->input('Device_Frame_HeadColor');
        $select->Device_Frame_Image_Path=$request->input('Device_Frame_Image_Path');
        $select->Device_Description=$request->input('Device_Description');
        $select->created_at = Carbon::now()->tz('Asia/Kolkata');
        $select->save();

        if(Auth::user()->User_Role==1){
            return redirect('Device-Manage');
        }
        else{
            return redirect('Company-Display');
        }
    }
    public function Put(){
        if(Auth::user()->User_Role==1){

            // $input=Device_Master_tbl::all();
            $input=Device_Master_tbl::paginate(6);
            $edit=Device_Type_tbl::all();
            $company=company_master_tbl::all();
            
            return view('SuperAdmin/Device_Manage')->with(['company'=>$company,'input'=>$input,'edit'=>$edit]);
        }
        else{

            $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
            $accdate=Carbon::parse($Acc->Company_Account_Validity);
            $current=Carbon::now();
                if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){
    
                    return redirect('Suspend');
    
                }
                $input=Device_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->paginate(6);
            // $input=Device_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
            $edit=Device_Type_tbl::all();
            
            return view('Admin/Company_display')->with(['input'=>$input,'edit'=>$edit]);
        }
    }
}
