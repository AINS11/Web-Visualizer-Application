@extends('layouts.user_type.auth')
@section('content')


<a href="javascript:history.back()"class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>

<div class="card p-3">
   <p class=" text-dark"> For <strong>{{ $select->Access_Name }} </strong></p><hr class="mt-0 w-10">
<form action="Admin-Permission-update/{{$select->Access_ID}}" method="POST">
    @csrf
    <div class="row">
        <div class="col-sm">
            <label for="Access_Name">Access Name</label>
            <input type="text" name="Access_Name" id="Access_Name" class="form-control form-control-sm" value="{{ $select->Access_Name }}">   
        </div>
        
        
        {{-- <div class="col-sm">
            <label for="inputCompany">Select User Name</label>
            <select id="inputCompany" class="form-control form-control-sm" required name="inputCompany">
             @if($select->User_ID!=null)
                @foreach ($input as $item)
                    @if($item->id==$select->User_ID)
                        <option value="{{$item->id}}">{{$item->name}}</option>
                    @endif    
                @endforeach
             @else
            
                <option selected value="">Choose...</option>
              @foreach ($input as $item)
                @foreach($see as $arr)
                    @if($arr == $item->id)
                    <option value="{{$item->id}}">{{$item->name}}</option>
                       @break
                    @else
                        
                    @endif
                @endforeach
              @endforeach
             @endif   
            </select>
        </div> --}}
        
        <div class="col-sm">
            <label for="Company_ID">Company Name</label>
            <select id="Company_ID" class="form-control form-control-sm" required name="Company_ID">
                <option value="{{$company->Company_ID}}" selected>{{$company->Company_Name}}</option>
            </select>
        </div>
        <div class="col-sm">
            <label for="Access_Description">Access Description</label>
            <textarea name="Access_Description" id="Access_Description" cols="40" rows="1" class="form-control form-control-sm">{{$select->Access_Description}}</textarea>
        </div>
    </div>
    <div class="table-responsive">
    <table class="table table-bordered text-sm p-0 mt-2 ">
        <tr class="text-center">
            <th>Dashboard</th>
            <th>User Manage</th>
            <th>Device Manage</th>
            <th>Program Manage</th>
        </tr>
        <tr class="text-center">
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
            <th>Custom Data Manage</th>
            <th>Access Manage</th>
        </tr>
        <tr class="text-center">
        <td >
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
    {{-- <a href="../Remove-Assigned/{{$select->Access_ID}}" class="btn btn-danger btn-sm">Remove Assigned</a>     --}}
</form>
    
    </div>

<script>



    $('#AM').on('change', function(){
       this.value = this.checked ? 1 : 0;
    
    }).change();
    
    $('#RM').on('change', function(){
       this.value = this.checked ? 1 : 0;
    
    }).change();
    
    $('#DPM').on('change', function(){
       this.value = this.checked ? 1 : 0;
    
    }).change();
    
    $('#DSM').on('change', function(){
       this.value = this.checked ? 1 : 0;
    
    }).change();
    
    $('#DM').on('change', function(){
       this.value = this.checked ? 1 : 0;
    
    }).change();
    
    $('#PM').on('change', function(){
       this.value = this.checked ? 1 : 0;
    
    }).change();
    $('#UM').on('change', function(){
       this.value = this.checked ? 1 : 0;
    
    }).change();
    
    $('#D').on('change', function(){
       this.value = this.checked ? 1 : 0;
    
    }).change();
    
    
    </script> 
@endsection