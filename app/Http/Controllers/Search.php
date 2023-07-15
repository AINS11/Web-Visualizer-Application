<?php

namespace App\Http\Controllers;

use App\Models\app_access_tbl;
use App\Models\company_master_tbl;
use App\Models\Custom_Service_Data_tbl;
use App\Models\Data_Service_Master_tbl;
use App\Models\Device_Master_tbl;
use App\Models\Device_Type_tbl;
use App\Models\Program_Master_tbl;
use App\Models\Publish_Data_Master_tbl;
use App\Models\role_master_tbl;
use App\Models\Service_Type_tbl;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\Factory;
use Illuminate\Pagination\Paginator;

class Search extends Controller
{
    public function search(Request $request){

        $company=company_master_tbl::where('Company_Name','LIKE',$request->input('Search').'%')->get();
        // dd($company);
        if($request->input('Search')==null){
            return redirect('Permission');
        }
        elseif(@$company[0]==null) {

            $user=$request->input('Search');
            $company=array();
            if($user=='Admin' or $user=='admin'or $user=='ad'or $user=='Ad'or $user=='A'or $user=='a'){
                $input=app_access_tbl::where('Access_Name','=',$user)->where('Access_ID','>',3)->orderBy('Company_ID')->paginate(6);
                for($i=0; $i<sizeof($input); $i++){
                    $arr=company_master_tbl::where('Company_ID','=',$input[$i]->Company_ID)->first();
                    array_push($company,$arr);
                }
                
                return view('SuperAdmin/Permission/Permission')->with(['company'=>$company,'input'=>$input,'msg'=>'done']);
            }
            elseif($user=='User' or $user=='user' or $user=='U'or $user=='u'){
                $input=app_access_tbl::where('Access_Name','=',$user)->where('Access_ID','>',3)->orderBy('Company_ID')->paginate(6);
                for($i=0; $i<sizeof($input); $i++){
                    $arr=company_master_tbl::where('Company_ID','=',$input[$i]->Company_ID)->first();
                    array_push($company,$arr);
                }
                return view('SuperAdmin/Permission/Permission')->with(['company'=>$company,'input'=>$input,'msg'=>'done']);
            
            }
        }

        $see=array();
        for ($i=0; $i <sizeof($company) ; $i++) { 
            $check=app_access_tbl::where('Company_ID','=',$company[$i]->Company_ID)->where('Access_ID','>',3)->orderBy('Company_ID')->first();
            if($check!=null){
                array_push($see,$check);
            }
        }
         $input=new Paginator($see,6);

        return view('SuperAdmin/Permission/Permission')->with(['company'=>@$company,'input'=>$input,'msg'=>'done']);

    }

    public function Search_user(Request $request){

        $company=company_master_tbl::where('Company_Name','LIKE',$request->input('Search').'%')->get();
        // dd($company);
        $user_input=$request->input('Search');
        
        if($request->input('Search')==null){
            return redirect('user-management');
        }
        elseif(@$company[0]==null){
            $company=array();
            if($user_input=='Admin' or $user_input=='admin' or $user_input=='a' or $user_input=='Ad'or $user_input=='A'){
                
                @$input=User::where('User_Role','=',2)->orderBy('Company_ID')->paginate(6);
                for($i=0; $i<sizeof($input); $i++){
                    $arr=company_master_tbl::where('Company_ID','=',$input[$i]->Company_ID)->first();
                    array_push($company,$arr);
                }
                return view('SuperAdmin/user_Management')->with(['input'=>@$input, 'company'=>$company]);
                
            }
            elseif($user_input=='User' or $user_input=='user' or $user_input=='u' or $user_input=='U' or $user_input=='USer'){
        
                @$input=User::where('User_Role','=',3)->orderBy('Company_ID')->paginate(6);
                for($i=0; $i<sizeof($input); $i++){
                    $arr=company_master_tbl::where('Company_ID','=',$input[$i]->Company_ID)->first();
                    array_push($company,$arr);
                }
                return view('SuperAdmin/user_Management')->with(['input'=>@$input, 'company'=>$company]);
            }
        }
        // @$input=User::where('Company_ID','=',$company[0]->Company_ID)->orderBy('Company_ID')->paginate(6);

        $see=array();
        for ($i=0; $i <sizeof($company) ; $i++) { 
            $check=User::where('Company_ID','=',$company[$i]->Company_ID)->orderBy('Company_ID')->first();
            if($check!=null){
                array_push($see,$check);
            }
        }
         @$input=new Paginator($see,6);
       
        return view('SuperAdmin/user_Management')->with(['input'=>$input, 'company'=>$company]);
    }

    public function Search_company(Request $request){
        $input=company_master_tbl::where('Company_Name','LIKE',$request->input('Search').'%')->paginate(6);
        return view('SuperAdmin/Company_management')->with(['input'=>@$input]);
    }
    public function Search_device(Request $request){
        
        $company=company_master_tbl::where('Company_Name','LIKE',$request->input('Search').'%')->get();
      
        if($request->input('Search')==null){
            return redirect('Device-Manage');
        }
        elseif(@$company[0]==null){
            $input=Device_Master_tbl::where('Device_Name','LIKE',$request->input('Search').'%')->paginate(6);
            $company=array();
            for($i=0; $i<sizeof($input); $i++){
                $arr=company_master_tbl::where('Company_ID','=',$input[$i]->Company_ID)->first();
                array_push($company,$arr);
            }
            $edit=Device_Type_tbl::all();
            return view('SuperAdmin/Device_Manage')->with(['company'=>$company,'input'=>$input,'edit'=>$edit]);
        }
        else{
            // $input=Device_Master_tbl::where('Company_ID','=',$company[0]->Company_ID)->paginate(6);
            
            $see=array();
            for ($i=0; $i <sizeof($company) ; $i++) { 
                $check=Device_Master_tbl::where('Company_ID','=',$company[$i]->Company_ID)->orderBy('Company_ID')->first();
                if($check!=null){
                    array_push($see,$check);
                }
            }
             @$input=new Paginator($see,6);
            
            $edit=Device_Type_tbl::all();
        
            return view('SuperAdmin/Device_Manage')->with(['company'=>$company,'input'=>$input,'edit'=>$edit]);
        }
    }

    public function Search_data(Request $request){

        $select=company_master_tbl::where('Company_Name','LIKE',$request->input('Search').'%')->get();
        if($request->input('Search')==null){
            return redirect('Data-service-management');
        }
        elseif(@$select[0]==null){
            $input=Data_Service_Master_tbl::where('Service_Name','LIKE',$request->input('Search').'%')->paginate(6);
            $select=array();
            for($i=0; $i<sizeof($input); $i++){
                $arr=company_master_tbl::where('Company_ID','=',$input[$i]->Company_ID)->first();
                array_push($select,$arr);
            }
            $data=Service_Type_tbl::all();
            return view('SuperAdmin/Data_service_management')->with(['input'=>$input,'select'=>$select,'data'=>$data]);
        }
        // $input=Data_Service_Master_tbl::where('Company_ID','=',$select[0]->Company_ID)->paginate(6);
        
        $see=array();
        for ($i=0; $i <sizeof($select) ; $i++) { 
            $check=Data_Service_Master_tbl::where('Company_ID','=',$select[$i]->Company_ID)->orderBy('Company_ID')->first();
            if($check!=null){
                array_push($see,$check);
            }
        }
         @$input=new Paginator($see,6);
        
        
        
        $data=Service_Type_tbl::all();
        return view('SuperAdmin/Data_service_management')->with(['input'=>$input,'select'=>$select,'data'=>$data]);
    }

    public function Search_custom(Request $request){
        
        $select=company_master_tbl::where('Company_Name','LIKE',$request->input('Search').'%')->get();
        if($request->input('Search')==null){
            return redirect('Custom-Data-Service');
        }
        elseif(@$select[0]==null){
            
            $show=Custom_Service_Data_tbl::where('Custom_Service_Name','LIKE',$request->input('Search').'%')->paginate(6);
            
            $select=array();
            for($i=0; $i<sizeof($show); $i++){
                $arr=company_master_tbl::where('Company_ID','=',$show[$i]->Company_ID)->first();
                array_push($select,$arr);
            }
            return view('SuperAdmin/Custom_data_service')->with(['show'=>$show,'select'=>$select]);
        }
        else{
            // $show=Custom_Service_Data_tbl::where('Company_ID','=',$select[0]->Company_ID)->paginate(6);
            

            $see=array();
            for ($i=0; $i <sizeof($select) ; $i++) { 
                $check=Custom_Service_Data_tbl::where('Company_ID','=',$select[$i]->Company_ID)->orderBy('Company_ID')->first();
                if($check!=null){
                    array_push($see,$check);
                }
            }
             @$show=new Paginator($see,6);
            // dd($show);
            return view('SuperAdmin/Custom_data_service')->with(['show'=>$show,'select'=>$select]);
        }
    }

    public function Search_program(Request $request){

        $company=company_master_tbl::where('Company_Name','LIKE',$request->input('Search').'%')->get();
    //    dd($company);
        if($request->input('Search')==null){
            return redirect('Program');
        }
        elseif(@$company[0]==null){
            $show=Program_Master_tbl::where('Program_Name','LIKE',$request->input('Search').'%')->paginate(6);
            $company=array();
            for ($i=0; $i < sizeof($show); $i++) { 
                $arr=company_master_tbl::where('Company_ID','=',$show[$i]->Company_ID)->first();         
                array_push($company,$arr);
            }
            return view('SuperAdmin/Program')->with(['show'=>$show,'company'=>$company]);
        }
        else{
            // $show=Program_Master_tbl::where('Company_ID','=',$company[0]->Company_ID)->paginate(6);

            $see=array();
            for ($i=0; $i <sizeof($company) ; $i++) { 
                $check=Program_Master_tbl::where('Company_ID','=',$company[$i]->Company_ID)->orderBy('Company_ID')->first();
                if($check!=null){
                    array_push($see,$check);
                }
            }
             @$show=new Paginator($see,6);


            return view('SuperAdmin/Program')->with(['show'=>$show,'company'=>$company]);
        }


    }

    public function Search_publish(Request $request){
        
            $company=company_master_tbl::where('Company_Name','LIKE',$request->input('Search').'%')->get();
            // dd($company);
            if($request->input('Search')==null){
                return redirect('Display-publish');
            }
            $device=Device_Master_tbl::where('Company_ID','LIKE',$company[0]->Company_ID)->get();
            $input=Publish_Data_Master_tbl::where('Company_ID','LIKE',$company[0]->Company_ID)->paginate(6);
            $program=Program_Master_tbl::where('Company_ID','LIKE',$company[0]->Company_ID)->get();
            
            return view('SuperAdmin/Data_publish')->with(['input'=>$input,'device'=>$device,'company'=>$company,'program'=>$program]);
    }
}
