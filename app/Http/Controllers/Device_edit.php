<?php

namespace App\Http\Controllers;

use App\Models\company_master_tbl;
use App\Models\Device_Master_tbl;
use Illuminate\Support\Facades\Auth;
use App\Models\Device_Type_tbl;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Device_edit extends Controller
{
    public function Bin(){
        if(Auth::user()->User_Role==1){
            $input = Device_Master_tbl::onlyTrashed()->get();
            return view('SuperAdmin/Trash/Device_bin')->with(['input' => $input]);
        }
        else{
           
            $input=Device_Master_tbl::onlyTrashed()->where('Company_ID','=',Auth::user()->Company_ID)->get();
           
            return view('Admin/Trash/Admin_displaybin')->with(['input' => $input]);
        }
    }

    public function Edit($did){

        
        if(Auth::user()->User_Role==1){
            $path =  Storage::disk('local')->allFiles();
            $edit=Device_Master_tbl::find($did);
            $try=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
  

            $matchingFiles = preg_grep('/'.$try->Company_Token.'/', $path);

            $matchingFiles=str_replace('public','../public',$matchingFiles);


            $input=Device_Type_tbl::all();
            return view('SuperAdmin/Crud/edit_device')->with(['edit' => $edit,'input'=>$input,'matchingFiles'=>$matchingFiles]);
        }
        else{
            $path =  Storage::disk('local')->allFiles();
            $edit=Device_Master_tbl::find($did);
            $try=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
  

            $matchingFiles = preg_grep('/'.$try->Company_Token.'/', $path);

            $matchingFiles=str_replace('public','../public',$matchingFiles);

            // dd($matchingFiles);

            $input=Device_Type_tbl::all();
            return view('SuperAdmin/Crud/edit_device')->with(['edit' => $edit,'input'=>$input,'matchingFiles'=>$matchingFiles]);
        }
    }

    public function Deleteforever($did){

        Device_Master_tbl::withTrashed()->find($did)->forceDelete();

        if(Auth::user()->User_Role==1){
            return redirect('Device-Trash');
        }
        else{
            return redirect('Admin-Display-trash');
        }
    }

    public function Delete($did){

        $device=Device_Master_tbl::find($did);
        $device->delete();
        $device->deleted_at=Carbon::now()->tz('Asia/Kolkata');
        $device->save();

        if(Auth::user()->User_Role==1){
            return redirect('Device-Manage');
        }
        else{
            return redirect('Company-Display')->with(['delete'=>'Deleted Successfully!!']);;
        }
    }

    public function Update(Request $request ,$did){
        
        $input=Device_Master_tbl::find($did);
        $input->Device_Name=$request->input('Device_Name');
        $input->Device_FrameHeight=$request->input('Device_FrameHeight');
        $input->Device_FrameWidth=$request->input('Device_FrameWidth');
        $input->Device_Type_ID=$request->input('Device_Type_ID');
        $input->Device_Frame_Xpos=$request->input('Device_Frame_Xpos');
        $input->Device_Frame_Ypos=$request->input('Device_Frame_Ypos');
        $input->Device_Cols=$request->input('Device_Cols');
        $input->Device_Rows=$request->input('Device_Rows');
        $input->Device_Frame_BGColor=$request->input('Device_Frame_BGColor');
        $input->Device_Frame_HeadColor=$request->input('Device_Frame_HeadColor');
        $input->Device_Frame_Image_Path=$request->input('Device_Frame_Image_Path');
        $input->Device_Description=$request->input('Device_Description');
        $input->updated_at = Carbon::now()->tz('Asia/Kolkata');
        $input->save();

        if(Auth::user()->User_Role==1){
            return redirect('Device-Manage');
        }
        else{
            return redirect('Company-Display')->with(['success'=>'Updated Successfully!!']);;
        }
    }

    public function Restore($did)
    {
        Device_Master_tbl::withTrashed()->find($did)->restore();

        if(Auth::user()->User_Role==1){
            return redirect('Device-Trash');
        }
        else{
            return redirect('Admin-Display-trash');
        }
    }
}
