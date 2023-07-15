<?php

namespace App\Http\Controllers;

use App\Models\Custom_Service_Data_tbl;
use App\Models\Data_Service_Master_tbl;
use App\Models\live_device_tbl;
use App\Models\Program_Page_tbl;
use App\Models\Publish_Data_Master_tbl;
use App\Models\Service_Type_tbl;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class API_Data_service extends Controller
{
    public function Send(Request $request, $comID, $pubID, $serID)
    {

        // $publish=Publish_Data_Master_tbl::where('Publish_ID','=',$pubID)->where('Company_ID','=',$comID)->first();
        $check = Data_Service_Master_tbl::where('Company_ID','=',$comID)->where('Service_ID','=',$serID)->first();
        if ($check->Company_ID == $comID) {

            // $update=DB::table('live_device_tbls')->update($request->all());  
            if(!$request->json()->all()){

                $xmldata = simplexml_load_string($request->getContent());
                $jsonArray = $this->XML($xmldata);
                $check->Service_Data= json_encode($jsonArray,JSON_PRETTY_PRINT);
            }
            else{
                $check->Service_Data=$request->json()->all();
            }
           $check->updated_at=Carbon::now()->tz('Asia/Kolkata');
           $check->save();

            return "{'OK'}";
        } else {
            return "{'Error'}";
        }
    }
    public function Check( $comID,$pubID, $serID){
        $publish=Publish_Data_Master_tbl::where('Publish_ID','=',$pubID)->where('Company_ID','=',$comID)->first();
        $check = Data_Service_Master_tbl::where('Company_ID','=',$publish->Company_ID)->where('Service_ID','=',$serID)->first();

        
        return $check->Service_Data;
    }
    public function Checklive( $comID,$pubID, $serID){

        $publish=Publish_Data_Master_tbl::where('Publish_ID','=',$pubID)->where('Company_ID','=',$comID)->first();
        $check = Data_Service_Master_tbl::where('Company_ID','=',$publish->Company_ID)->where('Service_ID','=',$serID)->first();
        
        // $check = Data_Service_Master_tbl::where('Company_ID','=',$comID)->where('Service_ID','=',$serID)->first();

        DB::table('live_device_tbls')->where('Company_ID', '=',$publish->Company_ID)->where('Device_ID', '=', $publish->Device_ID)->update(['Device_Status' => 0, 'Device_Comm_Last_Event_on' => Carbon::now()->tz('Asia/Kolkata')]);

        return $check->Service_Data;
    }
    public function XML($xml){
        $array = array();

        foreach ($xml->children() as $child) {
            $tagName = $child->getName();
            $data = $this->XML($child);
    
            if (!isset($array[$tagName])) {
                $array[$tagName] = $data;
            } else {
                if (!is_array($array[$tagName]) || !isset($array[$tagName][0])) {
                    $array[$tagName] = array($array[$tagName]);
                }
                $array[$tagName][] = $data;
            }
        }
    
        if (empty($array)) {
            $array = (string)$xml;
        }
    
        return $array;
    }
}
