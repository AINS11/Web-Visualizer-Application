<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Custom_Service_Data_tbl;
use App\Models\Data_Service_Master_tbl;
use App\Models\Device_Master_tbl;
use App\Models\live_device_tbl;
use Illuminate\Support\Facades\DB;
use App\Models\Publish_Data_Master_tbl;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class API_Data_Info extends Controller
{
    public function data($id, $id2, $id3)
    {

        $publish = Publish_Data_Master_tbl::where('Company_ID', '=', $id)->where('Publish_ID', '=', $id2)->first();

        $see = DB::select('select * from program__page_tbls where Program_ID = ?', [$publish->Program_ID]);
        $service_data = null;

        if ($see[0]->Data_Service_ID == $id3) {
            $service_data = Custom_Service_Data_tbl::where('Custom_Data_Service_ID', '=', $id3)->first();
        }
        return $service_data->Custom_Data;
    }

    public function feed($id, $id2, $id3)
    {
        $publish = Publish_Data_Master_tbl::where('Company_ID', '=', $id)->where('Publish_ID', '=', $id2)->first();
        $see = DB::select('select * from program__page_tbls where Program_ID = ?', [$publish->Program_ID]);
        if ($see[0]->Input_Data_Type == 1) {

            if ($see[0]->Data_Service_ID == $id3) {

                $insert = Custom_Service_Data_tbl::where('Custom_Data_Service_ID', '=', $id3)->first();

                $HEADER = $insert->Service_Data_Header;
                if ($insert->Service_Data_Pull_Method == 0) {
                    $METHOD = "GET";
                } else {
                    $METHOD = "POST";
                }
                $CONTENT = $insert->Service_Data_Request_Content;
                $URL = $insert->Custom_API_URL;

                $opts = array(
                    'http' => array(
                        "timeout"=>5,
                        'method' => $METHOD,
                        'header' => $HEADER,
                        'content' => $CONTENT,
                    )
                );

                $context = stream_context_create($opts);


                $file =@file_get_contents($URL, false, $context);



                if (@file_get_contents($URL, false, $context) === false) {

                    // $file=file_get_contents("http://localhost/api/Show/Data_info/{$publish->Company_ID}/{$publish->Publish_ID}/{$see[0]->Data_Service_ID}");

                    $data = $insert->Custom_Data;
                    // $live=DB::table('live_device_tbls')->where('Company_ID','=',$publish->Company_ID)->where('Device_ID','=',$publish->Device_ID)->first();
                    // $live->Device_Status=1;
             
         
                    
                    return $data;
                } else {
                    $insert['Custom_Data'] = $file;
                    $insert->updated_at=Carbon::now()->tz('Asia/Kolkata');
                    $insert->save();

                    // $live=DB::table('live_device_tbls')->where('Company_ID','=',$publish->Company_ID)->where('Device_ID','=',$publish->Device_ID)->first();
                   
                    // $live->Device_Status=0;
                    // $live->Device_Comm_Last_Event_on=Carbon::now()->tz('Asia/Kolkata');
                    // $live->save();
                   
                    return $file;
                }
            }
        }
    }
    
    public function feedlive($id, $id2, $id3)
    {
        $publish = Publish_Data_Master_tbl::where('Company_ID', '=', $id)->where('Publish_ID', '=', $id2)->first();
        $see = DB::select('select * from program__page_tbls where Program_ID = ?', [$publish->Program_ID]);
        if ($see[0]->Input_Data_Type == 1) {

            if ($see[0]->Data_Service_ID == $id3) {

                $insert = Custom_Service_Data_tbl::where('Custom_Data_Service_ID', '=', $id3)->first();

                $HEADER = $insert->Service_Data_Header;
                if ($insert->Service_Data_Pull_Method == 0) {
                    $METHOD = "GET";
                } else {
                    $METHOD = "POST";
                }
                $CONTENT = $insert->Service_Data_Request_Content;
                $URL = $insert->Custom_API_URL;

                $opts = array(
                    'http' => array(
                       
                        'method' => $METHOD,
                        'header' => $HEADER,
                        'content' => $CONTENT,
                    )
                );

                $context = stream_context_create($opts);


                $file = @file_get_contents($URL, false, $context);

                if (@file_get_contents($URL, false, $context) === false) {

                    // $file=file_get_contents("http://localhost/api/Show/Data_info/{$publish->Company_ID}/{$publish->Publish_ID}/{$see[0]->Data_Service_ID}");

                    $data = $insert->Custom_Data;
                    $live=DB::table('live_device_tbls')->where('Company_ID','=',$publish->Company_ID)->where('Device_ID','=',$publish->Device_ID)->first();
                    // dd($live);
                    $live->Device_Status=1;
                    // $live->Device_Comm_Last_Event_on=Carbon::now()->tz('Asia/Kolkata');
                    
                    return $data;
                    
                } else {
                    $insert['Custom_Data'] = $file;
                    $insert->updated_at=Carbon::now()->tz('Asia/Kolkata');
                    $insert->save();

                    $live=DB::table('live_device_tbls')->where('Company_ID','=',$publish->Company_ID)->where('Device_ID','=',$publish->Device_ID)->first();
                    // dd($live);
                    $live->Device_Status=0;
                    $live->Device_Comm_Last_Event_on=Carbon::now()->tz('Asia/Kolkata');
                    // $live->save();
                   
                    return $file;
                }
            }
        }
    }
}
