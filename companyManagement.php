<?php

namespace App\Http\Controllers;

use App\Models\company_master_tbl;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Psy\Command\EditCommand;


class companyManagement extends Controller
{
    public function CompanyDisplay(Request $request){

      $input=company_master_tbl::paginate(6);

      return view('SuperAdmin/Company_management')->with(['input'=>@$input]);

    }
    public function display_submit(){
      
      return 0;

    }
}
