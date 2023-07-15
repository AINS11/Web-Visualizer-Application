<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Program_Master_tbl;
use App\Models\Program_Page_tbl;
use App\Models\Program_Template_tbl;
use App\Models\Publish_Data_Master_tbl;
use Illuminate\Http\Request;

class API_Table_Info extends Controller
{
    public function table($id, $id2, $id3)
    {


        $publish = Publish_Data_Master_tbl::find($id2);
        $page = null;
        $table = null;

        $page = DB::table('program__page_tbls')->where('Program_ID','=',$publish->Program_ID)->where('Data_Service_ID','=',$id3)->first();
   
        $template = Program_Template_tbl::where('Template_ID', '=', $page->Page_Template_ID)->first();
        if ($page->Page_Template_ID == $template->Template_ID) {
            $table = file_get_contents($template->Template_js_File_Path);
        }

        // $page=DB::select('select * from program__page_tbls where Data_Service_ID = ?',[$id3]);

        // $pages=$page[]

        $value = $table;

        $check = "../api/Device/Frame_info/{$id}/{$publish->Publish_ID}/{$page->Data_Service_ID}";

        $val = str_replace("##Table##", $check, $value);

        return $val;
    }
    public function tableframe($id, $id2, $id3)
    {

        $publish = Publish_Data_Master_tbl::find($id2);
        $page = null;
        $table = null;

        $page = DB::table('program__page_tbls')->where('Program_ID','=',$publish->Program_ID)->where('Data_Service_ID','=',$id3)->first();
   
        $template = Program_Template_tbl::where('Template_ID', '=', $page->Page_Template_ID)->first();
        if ($page->Page_Template_ID == $template->Template_ID) {
            $table = file_get_contents($template->Template_js_File_Path);
        }

        // $page=DB::select('select * from program__page_tbls where Data_Service_ID = ?',[$id3]);

        // $pages=$page[]

        $value = $table;

        $check = "../api/Show/Frame_info/{$id}/{$publish->Publish_ID}/{$page->Data_Service_ID}";

        $val = str_replace("##Table##", $check, $value);

        return $val;
    }
}
