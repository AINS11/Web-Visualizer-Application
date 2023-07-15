<?php

namespace App\Http\Controllers;

use App\Models\company_master_tbl;
use App\Models\event_tbl;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\Custom_Service_Data_tbl;
use App\Models\Data_Service_Master_tbl;
use App\Models\Program_Master_tbl;
use App\Models\Program_Page_tbl;
use App\Models\Program_Template_tbl;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;

class Config_program extends Controller
{
    public function config($did){
        $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
            if($Acc->Company_Account_Suspend==0){

                return redirect('Suspend');

            }
        $program=Program_Master_tbl::find($did);
        $Push=Data_Service_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
        $Pull=Custom_Service_Data_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
        $path =  Storage::disk('local')->allFiles();
        $template= Program_Template_tbl::all();
        $try=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        
        
        $matchingFiles = preg_grep('/'.$try->Company_Token.'/', $path); 
        
        $matchingFiles=str_replace('public','../public',$matchingFiles);
        // dd($matchingFiles);
        $page=DB::select('select * from program__page_tbls where Program_ID = ?', [$did]);



        return view('Admin/Configuration/Program_config')->with(['program'=>$program,'matchingFiles'=>$matchingFiles,'Pull'=>$Pull,'Push'=>$Push,'template'=>$template,'page'=>$page]);
    }

    public function input(Request $request,$did){

        $Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        $accdate=Carbon::parse($Acc->Company_Account_Validity);
        $current=Carbon::now();
            if($Acc->Company_Account_Suspend==0 OR $current->gt($accdate)){

                return redirect('Suspend');

            }
            
        $page=DB::table('program__page_tbls')->where('Program_ID','=',$did)->first();
        // dd($page);

        $company=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
        $user=User::where('Company_ID','=',$company->Company_ID)->first();
        $event= new event_tbl();
        $event->Company_ID=$request->input('Company_ID');
        $event['Event_Log']=json_encode("'Company': '[$company->Company_Name]' ,"." 'User Name': '[$user->name]' ,"." 'Action' : [Insert]");
        $event->save();

        $for=DB::select('select * from program__page_tbls');
        $check=null;
        for ($i=0; $i < sizeof($for); $i++) { 
            if ($request->input('Program_ID')==$for[$i]->Program_ID) {
                $check = true;  
                break;            
            }
            $check=false;
        }   
        if($check==true){
               DB::table('program__page_tbls')->where('Page_ID','=',$page->Page_ID)
               ->update(['Page_Name'=> $request->input('Page_Name'),'Page_Change_Interval'=> $request->input('Page_Change_Interval'),
                        'Page_Background_image'=> $request->input('Page_Background_image'),'Page_Data_Refresh_Interval'=> $request->input('Page_Data_Refresh_Interval'),
                        'Page_Data_Flip_Interval'=> $request->input('Page_Data_Flip_Interval'),'Input_Data_Type'=> $request->input('Input_Data_Type'),'Page_Header_Name'=>$request->input('Page_Header_Name'),
                        'Page_Logo'=> $request->input('Page_Logo'),'Data_Service_ID'=> $request->input('Data_Service_ID'),'Page_Template_ID'=> $request->input('Page_Template_ID'),
                        'Page_Header_Size'=>$request->input('Page_Header_Size'),'Page_Header_Color'=>$request->input('Page_Header_Color'),'Page_Header_XPos'=>$request->input('Page_Header_XPos'),
                        'Page_Header_YPos'=>$request->input('Page_Header_YPos'),'Table_Border_Color'=>$request->input('Table_Border_Color'),'Data_Font_Size'=>$request->input('Data_Font_Size'),
                        'Data_Font_Color'=>$request->input('Data_Font_Color'),'Page_Footer_Name'=>$request->input('Page_Footer_Name'),'Page_Footer_Color'=>$request->input('Page_Footer_Color'),
                        'Page_Footer_Scrolling'=>$request->input('Page_Footer_Scrolling')]);     
       

                        // $scroll=$request->input('Scrolling');
                      
        }
        else{
            $input=new Program_Page_tbl();
            $input->Program_ID=$request->input('Program_ID');
            $input->Page_Header_Name=$request->input('Page_Header_Name');
            $input->Page_Template_ID=$request->input('Page_Template_ID');
            $input->Data_Service_ID=$request->input('Data_Service_ID');
            $input->Page_Name=$request->input('Page_Name');
            $input->Page_Change_Interval=$request->input('Page_Change_Interval');
            $input->Page_Background_image=$request->input('Page_Background_image');
            $input->Page_Logo=$request->input('Page_Logo');
            $input->Page_Data_Refresh_Interval=$request->input('Page_Data_Refresh_Interval');
            $input->Page_Data_Flip_Interval=$request->input('Page_Data_Flip_Interval');
            $input->Input_Data_Type=$request->input('Input_Data_Type');
            $input->Page_Footer_Color=$request->input('Page_Footer_Color');
            $input->Page_Header_Size=$request->input('Page_Header_Size');
            $input->Page_Header_Color=$request->input('Page_Header_Color');
            $input->Page_Header_XPos=$request->input('Page_Header_XPos');
            $input->Page_Header_YPos=$request->input('Page_Header_YPos');
            $input->Table_Border_Color=$request->input('Table_Border_Color');
            $input->Data_Font_Size=$request->input('Data_Font_Size');
            $input->Data_Font_Color=$request->input('Data_Font_Color');
            $input->Page_Footer_Name=$request->input('Page_Footer_Name');
            $input->Page_Footer_Scrolling=$request->input('Page_Footer_Scrolling');
            $input->created_at = Carbon::now()->tz('Asia/Kolkata');
            
    

      
            
            $input->save();
        }


        return redirect('Company-Program');
    }
}
