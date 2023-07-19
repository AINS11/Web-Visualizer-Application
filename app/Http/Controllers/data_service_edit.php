<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\company_master_tbl;
use App\Models\event_tbl;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Data_Service_Master_tbl;
use App\Models\Service_Type_tbl;
use DOMDocument;
use Illuminate\Http\Request;
use SimpleXMLElement;

use function PHPUnit\Framework\isJson;

class data_service_edit extends Controller
{
    public function edit($did)
    {
        if (Auth::user()->User_Role == 1) {
            $input = Data_Service_Master_tbl::find($did);
            $select = company_master_tbl::where('Company_ID', '>=', 2)->get();
            $data = Service_Type_tbl::all();
            return view('SuperAdmin/Crud/edit_dataservice')->with(['input' => $input, 'select' => $select, 'data' => $data]);
        } else {
            $Acc = company_master_tbl::where('Company_ID', '=', Auth::user()->Company_ID)->first();
            $accdate = Carbon::parse($Acc->Company_Account_Validity);
            $current = Carbon::now();

            if ($Acc->Company_Account_Suspend == 0 or $current->gt($accdate)) {
                return redirect('Suspend');
            }

            $input = Data_Service_Master_tbl::find($did);
            $select = company_master_tbl::where('Company_ID', '=', Auth::user()->Company_ID)->get();
            $data = Service_Type_tbl::all();
            return view('SuperAdmin/Crud/edit_dataservice')->with(['input' => $input, 'select' => $select, 'data' => $data]);
        }
    }

    public function update(Request $request, $did)
    {   
        $input = Data_Service_Master_tbl::find($did);
        $input->Company_ID = $request->input('Company_ID');
        $input->Service_Name = $request->input('Service_Name');
        $input->Service_Input_Type = $request->input('Service_Input_Type');

        if ($request->input('Service_Input_Type') == 1) {


            $xmldata = simplexml_load_string($request->input('Service_Data'));
            $jsonArray = $this->XML($xmldata);
            // $data=file_get_contents("./assets/")
            

            // dd($jsonArray["Data"]["ROWS"]["COLS"][0]);
            $input->Service_Data = json_encode($jsonArray, JSON_PRETTY_PRINT);
        } else {
            $input->Service_Data = $request->input('Service_Data');
        }

        $input->updated_at = Carbon::now()->tz('Asia/Kolkata');
        $input->save();

        $company = company_master_tbl::where('Company_ID', '=', Auth::user()->Company_ID)->first();

        $user = User::where('Company_ID', '=', $company->Company_ID)->first();

        $event = new event_tbl();
        $event->Company_ID = $request->input('Company_ID');
        $event['Event_Log'] = json_encode("'Company': '[$company->Company_Name]' ," . " 'User Name': '[$user->name]' ," . " 'Action' : [Edit]");
        $event->save();

        if (Auth::user()->User_Role == 1) {
            return redirect('Data-service-management');
        } else {
            return redirect('Company-Data-Service')->with(['success' => 'Updated Successfully!!']);
        }
    }

    public function delete($did)
    {

        $delete = Data_Service_Master_tbl::find($did);
        $delete->delete();
        $delete->deleted_at = Carbon::now()->tz('Asia/Kolkata');
        $delete->save();


        $company = company_master_tbl::where('Company_ID', '=', Auth::user()->Company_ID)->first();

        $user = User::where('Company_ID', '=', $company->Company_ID)->first();

        $event = new event_tbl();
        $event->Company_ID = $company->Company_ID;
        $event['Event_Log'] = json_encode("Company: [$company->Company_Name] " . " User Name: [$user->name] " . " Action : [Deleted]");
        $event->save();

        if (Auth::user()->User_Role == 1) {
            return redirect('Data-service-management');
        } else {
            return redirect('Company-Data-Service')->with(['delete' => 'Deleted Successfully!!']);;
        }
    }

    public function bin()
    {
        if (Auth::user()->User_Role == 1) {
            $input = Data_Service_Master_tbl::onlyTrashed()->get();
            $select = company_master_tbl::where('Company_ID', '>=', 2)->get();
            $data = Service_Type_tbl::all();

            return view('SuperAdmin/Trash/Data_service_bin')->with(['input' => $input, 'select' => $select, 'data' => $data]);
        } else {
            $input = Data_Service_Master_tbl::onlyTrashed()->where('Company_ID', '=', Auth::user()->Company_ID)->get();
            $select = company_master_tbl::where('Company_ID', '=', Auth::user()->Company_ID)->get();
            $data = Service_Type_tbl::all();

            return view('Admin/Trash/Admin_dataservicebin')->with(['input' => $input, 'select' => $select, 'data' => $data]);
        }
    }

    public function restore($did)
    {

        Data_Service_Master_tbl::withTrashed()->find($did)->restore();
        if (Auth::user()->User_Role == 1) {
            return redirect('Data-Service-trash');
        } else {
            return redirect('Admin-Data-Service-trash');
        }
    }

    public function deleteforever($did)
    {

        Data_Service_Master_tbl::withTrashed()->find($did)->forceDelete();

        if (Auth::user()->User_Role == 1) {
            return redirect('Data-Service-trash');
        } else {
            return redirect('Admin-Data-Service-trash');
        }
    }

    public function XML($xml)
    {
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
