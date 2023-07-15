@extends('layouts.user_type.auth')
@section('content')
<style>
    input[type=number]::-webkit-inner-spin-button,
     input[type=number]::-webkit-outer-spin-button {
         -webkit-appearance: none;
         -moz-appearance: none;
         appearance: none;
         margin: 0;
     }
 </style>
 
<a href="javascript:history.back()" class="p-2 btn btn-dark"><i class="fa fa-arrow-left "></i></a>



<div class="card p-3">
    <form action="/Permission-update/{{$select->Access_ID}}" method="POST">
        @method('PUT')
        @csrf
        <div class="row">
            <div class="col">
                <label for="Access_Name">Access Name</label>
                <input type="text" id="Access_Name" name="Access_Name" class="form-control form-control-sm" required value="{{$select->Access_Name}}">
            </div>
            
            <div class="col-sm">
                <label for="Company_ID">Company Name</label><sup class="text-danger">*</sup>
                <select name="Company_ID" id="" class="form-control form-control-sm">
                    @foreach($input as $selects)
                    @if($selects->Company_ID==$select->Company_ID)
                    <option value="{{$selects->Company_ID}}">{{$selects->Company_Name}}</option>
                    @endif
                    @endforeach
                </select>
            </div>
            <div class="col-sm">
                <label for="Access_Description">Access Description</label>
                <textarea name="Access_Description" id="Access_Description" cols="40" rows="1"
                    class="form-control form-control-sm">{{$select->Access_Description}}</textarea>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered text-sm p-0 mt-2 ">
                <tr class="text-center">
                    {{-- <th>SuperAdmin</th> --}}
                    <th>Dashboard</th>
                    <th>User Manage</th>
                    <th>Device Manage</th>
                    <th>Program Manage</th>
                </tr>
                <tr class="text-center">
                    {{-- <td>
                        @if($select->SuperAdmin_Dashboard==1 )
                        <input type="checkbox" name="SuperAdmin_Dashboard" class="switch-input" value="1" checked>
                        @else
                        <input type="checkbox" name="SuperAdmin_Dashboard" value="0">
                        @endif
                    </td> --}}
                    <td>
                        @if($select->Dashboard==1)
                        <input type="checkbox" name="Dashboard" class="switch-input" value="1" checked>
                        @else
                        <input type="checkbox" name="Dashboard" value="0">
                        @endif
                    </td>
                    <td>
                        @if($select->User_Manage==1)
                        <input type="checkbox" name="User_Manage" class="switch-input" value="1" checked>
                        @else
                        <input type="checkbox" name="User_Manage" value="0">
                        @endif
                    </td>
                    <td>
                        @if($select->Device_Manage==1)
                        <input type="checkbox" name="Device_Manage" class="switch-input" value="1" checked>
                        @else
                        <input type="checkbox" name="Device_Manage" value="0">
                        @endif
                    </td>
                    <td>
                        @if($select->Program_Manage==1)
                        <input type="checkbox" name="Program_Manage" class="switch-input" value="1" checked>
                        @else
                        <input type="checkbox" name="Program_Manage" value="0">
                        @endif
                    </td>
                </tr>
                <tr class="text-center">
                    <th>Data Service Manage</th>
                    <th>Data Publish Manage</th>
                    <th>Role Manage</th>
                    <th>Access Manage</th>
                </tr>
                <tr class="text-center">
                    <td>
                        @if($select->DataService_Manage==1)
                        <input type="checkbox" name="DataService_Manage" class="switch-input" value="1" checked>
                        @else
                        <input type="checkbox" name="DataService_Manage" value="0">
                        @endif
                    </td>
                    <td>
                        @if($select->DataPublish_Manage==1)
                        <input type="checkbox" name="DataPublish_Manage" class="switch-input" value="1" checked>
                        @else
                        <input type="checkbox" name="DataPublish_Manage" value="0">
                        @endif
                    </td>
                    <td>
                        @if($select->Role_manage==1)
                        <input type="checkbox" name="Role_manage" class="switch-input" value="1" checked>
                        @else
                        <input type="checkbox" name="Role_manage" value="0">
                        @endif
                    </td>
                    <td>
                        @if($select->Access_Manage==1)
                        <input type="checkbox" name="Access_Manage" class="switch-input" value="1" checked>
                        @else
                        <input type="checkbox" name="Access_Manage" value="0">
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <button type="submit" class="btn btn-dark p-2">Submit</button>
        {{-- <a href="../Remove/{{$select->Access_ID}}" class="btn btn-danger btn-sm">Remove Assigned</a>     --}}
    </form>

</div>


@endsection

