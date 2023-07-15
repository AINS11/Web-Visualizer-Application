<?php

namespace App\Http\Controllers;

use App\Models\Custom_Service_Data_tbl;
use App\Models\Data_Service_Master_tbl;
use App\Models\live_device_tbl;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Device_Master_tbl;
use App\Models\Device_Type_tbl;
use App\Models\Program_Master_tbl;
use Illuminate\Support\Facades\DB;
use App\Models\Program_Page_tbl;
use App\Models\Program_Template_tbl;
use App\Models\Publish_Data_Master_tbl;
use Illuminate\Http\Request;

class API_Frame_Info extends Controller
{
    public function frame($id, $id2, $id3)
    {

        $publish = Publish_Data_Master_tbl::where('Publish_ID', '=', $id2)->where('Company_ID', '=', $id)->first();
        $device = Device_Master_tbl::where('Device_ID', '=', $publish->Device_ID)->where('Company_ID', '=', $id)->first();


        $program = DB::select('select * from program__page_tbls where Program_ID = ?', [$publish->Program_ID]);


        if ($program[0]->Input_Data_Type == 0) {

            $see = Data_Service_Master_tbl::find($id3);

            $url = "../api/live/Data_Service_Info/{$publish->Company_ID}/{$publish->Publish_ID}/{$see->Service_ID}";

        } else {

            $see = Custom_Service_Data_tbl::where('Custom_Data_Service_ID', '=', $id3)->first();

            $url = "../api/Showlive/Data_info/{$publish->Company_ID}/{$publish->Publish_ID}/{$see->Custom_Data_Service_ID}";

            DB::table('live_device_tbls')->where('Company_ID', '=', $publish->Company_ID)->where('Device_ID', '=', $publish->Device_ID)->update(['Device_Status' => 0, 'Device_Comm_Last_Event_on' => Carbon::now()->tz('Asia/Kolkata')]);

        }

        if ($program[0]->Page_Template_ID == 1) {

            $data = json_decode(file_get_contents('./assets/Frame_Config.json'));

            $data->FRAME_TEMPLETE = $device->Template;
            $data->FRAME_POS_X = $device->Device_Frame_Xpos . 'px';
            $data->FRAME_POS_Y = $device->Device_Frame_Ypos . 'px';
            $data->FRAMEBODY[0]->URL = $program[0]->Page_Background_image;
            $data->FRAMEBODY[0]->BGCOLOR = $device->Device_Frame_BGColor;
            $data->FRAME_HEADER[0]->COLOR = $device->Device_Frame_HeadColor;
            $data->FRAME_HEADER[0]->LOGO_URL = $program[0]->Page_Logo;
            $data->DATA_BINDING->SERVICE_DATA_URL = $url;
            $data->FRAME_HEIGHT = $device->Device_FrameHeight . 'px';
            $data->FRAME_WIDTH = $device->Device_FrameWidth . 'px';
            $data->TABLE->T_ROWS = $device->Device_Rows;
            $data->TABLE->T_COLS = $device->Device_Cols;
            $data->FRAME_HEADER[0]->NAME->TITLE = $program[0]->Page_Header_Name;
            $data->FRAME_HEADER[0]->NAME->SIZE = $program[0]->Page_Header_Size . 'px';
            $data->FRAME_HEADER[0]->NAME->COLOR = $program[0]->Page_Header_Color;
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_X = $program[0]->Page_Header_XPos . 'px';
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_Y = $program[0]->Page_Header_YPos . 'px';
            $data->TABLE->TABLECOLOR = $program[0]->Table_Border_Color;
            $data->TABLE->SIZE = $program[0]->Data_Font_Size . 'px';
            $data->TABLE->FONTCOLOR = $program[0]->Data_Font_Color;
            $data->FRAME_FOOTER[0]->MARQUEE->START = $program[0]->Page_Footer_Scrolling;
        } 
        
        else if($program[0]->Page_Template_ID == 2) {
            $data = json_decode(file_get_contents('./assets/Frame2.json'));

            $data->FRAME_TEMPLETE = $device->Template;
            $data->FRAME_POS_X = $device->Device_Frame_Xpos . 'px';
            $data->FRAME_POS_Y = $device->Device_Frame_Ypos . 'px';
            $data->FRAMEBODY[0]->URL = $program[0]->Page_Background_image;
            $data->FRAMEBODY[0]->BGCOLOR = $device->Device_Frame_BGColor;
            $data->FRAME_HEADER[0]->COLOR = $device->Device_Frame_HeadColor;
            $data->FRAME_HEADER[0]->LOGO_URL = $program[0]->Page_Logo;
            $data->DATA_BINDING->SERVICE_DATA_URL = $url;
            $data->FRAME_HEIGHT = $device->Device_FrameHeight . 'px';
            $data->FRAME_WIDTH = $device->Device_FrameWidth . 'px';
            $data->TABLE->T_ROWS = $device->Device_Rows;
            $data->TABLE->T_COLS = $device->Device_Cols;
            $data->FRAME_HEADER[0]->NAME->TITLE = $program[0]->Page_Header_Name;
            $data->FRAME_HEADER[0]->NAME->SIZE = $program[0]->Page_Header_Size . 'px';
            $data->FRAME_HEADER[0]->NAME->COLOR = $program[0]->Page_Header_Color;
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_X = $program[0]->Page_Header_XPos . 'px';
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_Y = $program[0]->Page_Header_YPos . 'px';
            $data->TABLE->TABLECOLOR = $program[0]->Table_Border_Color;
            $data->TABLE->SIZE = $program[0]->Data_Font_Size . 'px';
            $data->TABLE->FONTCOLOR = $program[0]->Data_Font_Color;
         
        }
        else if($program[0]->Page_Template_ID == 3){
            $data = json_decode(file_get_contents('./assets/Frame3.json'));

            $data->FRAME_HEADER[0]->NAME->TITLE = $program[0]->Page_Header_Name;
            $data->FRAME_HEADER[0]->NAME->SIZE = $program[0]->Page_Header_Size . 'px';
            $data->FRAME_HEADER[0]->NAME->COLOR = $program[0]->Page_Header_Color;
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_X = $program[0]->Page_Header_XPos . 'px';
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_Y = $program[0]->Page_Header_YPos . 'px';
            $data->FRAME_TEMPLETE = $device->Template;
            $data->FRAME_POS_X = $device->Device_Frame_Xpos . 'px';
            $data->FRAME_POS_Y = $device->Device_Frame_Ypos . 'px';
            $data->TABLE->T_ROWS = $device->Device_Rows;
            $data->TABLE->T_COLS = $device->Device_Cols;
            $data->TABLE->TABLECOLOR = $program[0]->Table_Border_Color;
            $data->FRAMEBODY[0]->URL = $program[0]->Page_Background_image;
            $data->FRAMEBODY[0]->BGCOLOR = $device->Device_Frame_BGColor;
            $data->FRAME_HEADER[0]->COLOR = $device->Device_Frame_HeadColor;
            $data->FRAME_HEADER[0]->LOGO_URL = $program[0]->Page_Logo;
            $data->DATA_BINDING->SERVICE_DATA_URL = $url;
        }
        else if($program[0]->Page_Template_ID == 4){
            $data = json_decode(file_get_contents('./assets/Frame_Config_Circular.json'));

            $data->FRAME_HEADER[0]->NAME->TITLE = $program[0]->Page_Header_Name;
            $data->FRAME_HEADER[0]->NAME->SIZE = $program[0]->Page_Header_Size . 'px';
            $data->FRAME_HEADER[0]->NAME->COLOR = $program[0]->Page_Header_Color;
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_X = $program[0]->Page_Header_XPos . 'px';
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_Y = $program[0]->Page_Header_YPos . 'px';
            $data->FRAME_TEMPLETE = $device->Template;
            $data->FRAME_POS_X = $device->Device_Frame_Xpos . 'px';
            $data->FRAME_POS_Y = $device->Device_Frame_Ypos . 'px';
            $data->TABLE->T_ROWS = $device->Device_Rows;
            $data->TABLE->T_COLS = $device->Device_Cols;
            $data->TABLE->TABLECOLOR = $program[0]->Table_Border_Color;
            $data->FRAMEBODY[0]->URL = $program[0]->Page_Background_image;
            $data->FRAMEBODY[0]->BGCOLOR = $device->Device_Frame_BGColor;
            $data->FRAME_HEADER[0]->COLOR = $device->Device_Frame_HeadColor;
            $data->FRAME_HEADER[0]->LOGO_URL = $program[0]->Page_Logo;
            $data->DATA_BINDING->SERVICE_DATA_URL = $url;
        }
        else{
                $data = json_decode(file_get_contents('./assets/Frame_Custom.json'));
    
                $data->FRAME_TEMPLETE = $device->Template;
                $data->FRAME_POS_X = $device->Device_Frame_Xpos . 'px';
                $data->FRAME_POS_Y = $device->Device_Frame_Ypos . 'px';
                $data->FRAMEBODY[0]->URL = $program[0]->Page_Background_image;
                $data->FRAMEBODY[0]->BGCOLOR = $device->Device_Frame_BGColor;
                $data->FRAME_HEADER[0]->COLOR = $device->Device_Frame_HeadColor;
                $data->FRAME_HEADER[0]->LOGO_URL = $program[0]->Page_Logo;
                $data->DATA_BINDING->SERVICE_DATA_URL = $url;
                $data->FRAME_HEIGHT = $device->Device_FrameHeight . 'px';
                $data->FRAME_WIDTH = $device->Device_FrameWidth . 'px';
                $data->TABLE->T_ROWS = $device->Device_Rows;
                $data->TABLE->T_COLS = $device->Device_Cols;
                $data->FRAME_HEADER[0]->NAME->TITLE = $program[0]->Page_Header_Name;
                $data->FRAME_HEADER[0]->NAME->SIZE = $program[0]->Page_Header_Size . 'px';
                $data->FRAME_HEADER[0]->NAME->COLOR = $program[0]->Page_Header_Color;
                $data->FRAME_HEADER[0]->NAME->FRAME_POS_X = $program[0]->Page_Header_XPos . 'px';
                $data->FRAME_HEADER[0]->NAME->FRAME_POS_Y = $program[0]->Page_Header_YPos . 'px';
                $data->TABLE->TABLECOLOR = $program[0]->Table_Border_Color;
                $data->TABLE->SIZE = $program[0]->Data_Font_Size . 'px';
                $data->TABLE->FONTCOLOR = $program[0]->Data_Font_Color;
                $data->FRAME_FOOTER[0]->MARQUEE->START = $program[0]->Page_Footer_Scrolling;
            
        }

        $data->DATA_BINDING->DATA_FLIP = ($program[0]->Page_Data_Flip_Interval) * 1000;
        $data->DATA_BINDING->REFRESH_INTERVAL = ($program[0]->Page_Data_Refresh_Interval) * 1000;

        if ($program[0]->Page_Footer_Name == null) {
            $data->FRAME_FOOTER[0]->NAME = "";
            $data->FRAME_FOOTER[0]->COLOR = "";
        } else {
            $data->FRAME_FOOTER[0]->NAME = $program[0]->Page_Footer_Name;
            $data->FRAME_FOOTER[0]->COLOR = $program[0]->Page_Footer_Color;
        }

        $putdata = json_encode($data);



        $live = DB::table('live_device_tbls')->where('Company_ID', '=', $id)->where('Device_ID', '=', $publish->Device_ID)->first();
        
        // if($live==null){
        //     $live=new live_device_tbl();
        //     $live->Company_ID=$publish->Company_ID;
        //     $live->Device_ID=$publish->Device_ID;
        //     $live->created_at=Carbon::now()->tz('Asia/Kolkata');
        //     $live->Device_Status=0;
        //     $live->save();
        // }
        $now = Carbon::now()->subMinute(1)->tz('Asia/Kolkata');

        if ($now->gt($live->Device_Comm_Last_Event_on)) {
            DB::table('live_device_tbls')->where('Company_ID', '=', $id)->where('Device_ID', '=', $live->Device_ID)->update(['Device_Status' => 0]);
        }

        // file_put_contents('./assets/Frame_Config.json', $putdata, LOCK_EX);

        return $putdata;
    }

    public function feed($id, $id2, $id3)
    {

        $publish = Publish_Data_Master_tbl::where('Publish_ID', '=', $id2)->where('Company_ID', '=', $id)->first();
        $device = Device_Master_tbl::where('Device_ID', '=', $publish->Device_ID)->where('Company_ID', '=', $id)->first();


        $program = DB::select('select * from program__page_tbls where Program_ID = ?', [$publish->Program_ID]);


        if ($program[0]->Input_Data_Type == 0) {

            $see = Data_Service_Master_tbl::find($id3);

            $url = "../api/Show/Data_Service_Info/{$publish->Company_ID}/{$publish->Publish_ID}/{$see->Service_ID}";

            // DB::table('live_device_tbls')->where('Company_ID', '=',$publish->Company_ID)->where('Device_ID', '=', $publish->Device_ID)->update(['Device_Status' => 0, 'Device_Comm_Last_Event_on' => Carbon::now()->tz('Asia/Kolkata')]);

        } else {

            $see = Custom_Service_Data_tbl::where('Custom_Data_Service_ID', '=', $id3)->first();

            $url = "../api/Device/Data_info/{$publish->Company_ID}/{$publish->Publish_ID}/{$see->Custom_Data_Service_ID}";
        }
        if ($program[0]->Page_Template_ID == 1) {

            $data = json_decode(file_get_contents('./assets/Frame_Config.json'));

            $data->FRAME_TEMPLETE = $device->Template;
            $data->FRAME_POS_X = $device->Device_Frame_Xpos . 'px';
            $data->FRAME_POS_Y = $device->Device_Frame_Ypos . 'px';
            $data->FRAMEBODY[0]->URL = $program[0]->Page_Background_image;
            $data->FRAMEBODY[0]->BGCOLOR = $device->Device_Frame_BGColor;
            $data->FRAME_HEADER[0]->COLOR = $device->Device_Frame_HeadColor;
            $data->FRAME_HEADER[0]->LOGO_URL = $program[0]->Page_Logo;
            $data->DATA_BINDING->SERVICE_DATA_URL = $url;
            $data->FRAME_HEIGHT = $device->Device_FrameHeight . 'px';
            $data->FRAME_WIDTH = $device->Device_FrameWidth . 'px';
            $data->TABLE->T_ROWS = $device->Device_Rows;
            $data->TABLE->T_COLS = $device->Device_Cols;
            $data->FRAME_HEADER[0]->NAME->TITLE = $program[0]->Page_Header_Name;
            $data->FRAME_HEADER[0]->NAME->SIZE = $program[0]->Page_Header_Size . 'px';
            $data->FRAME_HEADER[0]->NAME->COLOR = $program[0]->Page_Header_Color;
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_X = $program[0]->Page_Header_XPos . 'px';
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_Y = $program[0]->Page_Header_YPos . 'px';
            $data->TABLE->TABLECOLOR = $program[0]->Table_Border_Color;
            $data->TABLE->SIZE = $program[0]->Data_Font_Size . 'px';
            $data->TABLE->FONTCOLOR = $program[0]->Data_Font_Color;
            $data->FRAME_FOOTER[0]->MARQUEE->START = $program[0]->Page_Footer_Scrolling;
        }
        else if($program[0]->Page_Template_ID == 2){
            $data = json_decode(file_get_contents('./assets/Frame2.json'));

            $data->FRAME_HEADER[0]->NAME->TITLE = $program[0]->Page_Header_Name;
            $data->FRAME_HEADER[0]->NAME->SIZE = $program[0]->Page_Header_Size . 'px';
            $data->FRAME_HEADER[0]->NAME->COLOR = $program[0]->Page_Header_Color;
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_X = $program[0]->Page_Header_XPos . 'px';
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_Y = $program[0]->Page_Header_YPos . 'px';
            $data->FRAME_TEMPLETE = $device->Template;
            $data->TABLE->TABLECOLOR = $program[0]->Table_Border_Color;
            $data->FRAME_POS_X = $device->Device_Frame_Xpos . 'px';
            $data->FRAME_POS_Y = $device->Device_Frame_Ypos . 'px';
            $data->TABLE->T_ROWS = $device->Device_Rows;
            $data->TABLE->T_COLS = $device->Device_Cols;
            $data->FRAMEBODY[0]->URL = $program[0]->Page_Background_image;
            $data->FRAMEBODY[0]->BGCOLOR = $device->Device_Frame_BGColor;
            $data->FRAME_HEADER[0]->COLOR = $device->Device_Frame_HeadColor;
            $data->FRAME_HEADER[0]->LOGO_URL = $program[0]->Page_Logo;
            $data->DATA_BINDING->SERVICE_DATA_URL = $url;
        }
        else if($program[0]->Page_Template_ID==3){
            $data = json_decode(file_get_contents('./assets/Frame3.json'));

            $data->FRAME_HEADER[0]->NAME->TITLE = $program[0]->Page_Header_Name;
            $data->FRAME_HEADER[0]->NAME->SIZE = $program[0]->Page_Header_Size . 'px';
            $data->FRAME_HEADER[0]->NAME->COLOR = $program[0]->Page_Header_Color;
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_X = $program[0]->Page_Header_XPos . 'px';
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_Y = $program[0]->Page_Header_YPos . 'px';
            $data->FRAME_TEMPLETE = $device->Template;
            $data->FRAME_POS_X = $device->Device_Frame_Xpos . 'px';
            $data->FRAME_POS_Y = $device->Device_Frame_Ypos . 'px';
            $data->TABLE->T_ROWS = $device->Device_Rows;
            $data->TABLE->T_COLS = $device->Device_Cols;
            $data->TABLE->TABLECOLOR = $program[0]->Table_Border_Color;
            $data->FRAMEBODY[0]->URL = $program[0]->Page_Background_image;
            $data->FRAMEBODY[0]->BGCOLOR = $device->Device_Frame_BGColor;
            $data->FRAME_HEADER[0]->COLOR = $device->Device_Frame_HeadColor;
            $data->FRAME_HEADER[0]->LOGO_URL = $program[0]->Page_Logo;
            $data->DATA_BINDING->SERVICE_DATA_URL = $url;
            
        }
        else if($program[0]->Page_Template_ID==4){
            $data = json_decode(file_get_contents('./assets/Frame_Config_Circular.json'));

            $data->FRAME_HEADER[0]->NAME->TITLE = $program[0]->Page_Header_Name;
            $data->FRAME_HEADER[0]->NAME->SIZE = $program[0]->Page_Header_Size . 'px';
            $data->FRAME_HEADER[0]->NAME->COLOR = $program[0]->Page_Header_Color;
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_X = $program[0]->Page_Header_XPos . 'px';
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_Y = $program[0]->Page_Header_YPos . 'px';
            $data->FRAME_TEMPLETE = $device->Template;
            $data->FRAME_POS_X = $device->Device_Frame_Xpos . 'px';
            $data->FRAME_POS_Y = $device->Device_Frame_Ypos . 'px';
            $data->TABLE->T_ROWS = $device->Device_Rows;
            $data->TABLE->T_COLS = $device->Device_Cols;
            // $data->TABLE->TABLECOLOR = $program[0]->Table_Border_Color;
            $data->FRAMEBODY[0]->URL = $program[0]->Page_Background_image;
            $data->FRAMEBODY[0]->BGCOLOR = $device->Device_Frame_BGColor;
            $data->FRAME_HEADER[0]->COLOR = $device->Device_Frame_HeadColor;
            $data->FRAME_HEADER[0]->LOGO_URL = $program[0]->Page_Logo;
            $data->DATA_BINDING->SERVICE_DATA_URL = $url;
        }
        else{
            $data = json_decode(file_get_contents('./assets/Frame_Custom.json'));

            $data->FRAME_TEMPLETE = $device->Template;
            $data->FRAME_POS_X = $device->Device_Frame_Xpos . 'px';
            $data->FRAME_POS_Y = $device->Device_Frame_Ypos . 'px';
            $data->FRAMEBODY[0]->URL = $program[0]->Page_Background_image;
            $data->FRAMEBODY[0]->BGCOLOR = $device->Device_Frame_BGColor;
            $data->FRAME_HEADER[0]->COLOR = $device->Device_Frame_HeadColor;
            $data->FRAME_HEADER[0]->LOGO_URL = $program[0]->Page_Logo;
            $data->DATA_BINDING->SERVICE_DATA_URL = $url;
            $data->FRAME_HEIGHT = $device->Device_FrameHeight . 'px';
            $data->FRAME_WIDTH = $device->Device_FrameWidth . 'px';
            $data->TABLE->T_ROWS = $device->Device_Rows;
            $data->TABLE->T_COLS = $device->Device_Cols;
            $data->FRAME_HEADER[0]->NAME->TITLE = $program[0]->Page_Header_Name;
            $data->FRAME_HEADER[0]->NAME->SIZE = $program[0]->Page_Header_Size . 'px';
            $data->FRAME_HEADER[0]->NAME->COLOR = $program[0]->Page_Header_Color;
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_X = $program[0]->Page_Header_XPos . 'px';
            $data->FRAME_HEADER[0]->NAME->FRAME_POS_Y = $program[0]->Page_Header_YPos . 'px';
            $data->TABLE->TABLECOLOR = $program[0]->Table_Border_Color;
            $data->TABLE->SIZE = $program[0]->Data_Font_Size . 'px';
            $data->TABLE->FONTCOLOR = $program[0]->Data_Font_Color;
            $data->FRAME_FOOTER[0]->MARQUEE->START = $program[0]->Page_Footer_Scrolling;
        
    }

        $data->DATA_BINDING->DATA_FLIP = ($program[0]->Page_Data_Flip_Interval) * 1000;
        $data->DATA_BINDING->REFRESH_INTERVAL = ($program[0]->Page_Data_Refresh_Interval) * 1000;

        if ($program[0]->Page_Footer_Name == null) {
            $data->FRAME_FOOTER[0]->NAME = "";
            $data->FRAME_FOOTER[0]->COLOR = "";
        } else {
            $data->FRAME_FOOTER[0]->NAME = $program[0]->Page_Footer_Name;
            $data->FRAME_FOOTER[0]->COLOR = $program[0]->Page_Footer_Color;
        }

        $putdata = json_encode($data);

        $live = DB::table('live_device_tbls')->where('Company_ID', '=', $id)->where('Device_ID', '=', $publish->Device_ID)->first();
        if ($live == null) {
            $live = new live_device_tbl();
            $live->Company_ID = $publish->Company_ID;
            $live->Device_ID = $publish->Device_ID;
            $live->created_at = Carbon::now()->tz('Asia/Kolkata');
            $live->Device_Status = 1;
            $live->save();
        }
        $now = Carbon::now()->subMinute(1)->tz('Asia/Kolkata');

        if ($now->gt($live->Device_Comm_Last_Event_on)) {
            DB::table('live_device_tbls')->where('Company_ID', '=', $id)->where('Device_ID', '=', $live->Device_ID)->update(['Device_Status' => 1]);
        }


        return $putdata;
    }
}
