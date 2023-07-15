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

<a href="javascript:history.back()" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>
<div class="card p-3">
    <form action="{{url('Add-Custom/submit')}}" method="POST">
        @csrf
        <div class="row">
            <div class="col-sm">
            <label for="Custom_Service_Name">Custom Service Name</label>
            <input type="text" name="Custom_Service_Name" class="form-control form-control-sm ">
        </div>
        <div class="col">
            <label for="Company_ID">Company ID</label>
            <select name="Company_ID" class="form-control form-control-sm ">
                <option selected>Choose...</option>
                @foreach($input as $select)
                    @if($select->Company_ID>=2)
                    <option value="{{$select->Company_ID}}">{{$select->Company_Name}}</option>    
                    @endif
                @endforeach
            </select>
        </div>
        <div class="col">
            <label for="Service_Data_Pull_Method">Custom Service Method</label>
            <select name="Service_Data_Pull_Method" class="form-control form-control-sm ">
                <option selected>Choose....</option>
                <option value="0">Get</option>
                <option value="1">Post</option>
            </select>
        </div>
    </div>
    <div class="row">
        <div class="col-sm">
            <label for="Service_Data_Header">Custom Service Data Header</label>
            <textarea id="" cols="30" rows="1"  name="Service_Data_Header" class="form-control form-control-sm "></textarea>
        </div>
        <div class="col-sm">
            <label for="Service_Data_Request_Content">Service Data Request Content</label>
           <textarea id="" cols="30" rows="1" name="Service_Data_Request_Content" class="form-control form-control-sm "></textarea>
        </div>
    </div>
    <div class="row">
        <div class="col-sm">
            <label for="Cron_Method">Cron Method</label>
            <input type="text" name="Cron_Method" class="form-control form-control-sm ">
        </div>
        <div class="col-sm">
            <label for="Custom_API_URL">Custom API URL</label>
            <input type="text" name="Custom_API_URL" class="form-control form-control-sm ">
        </div>
    </div>
    <button type="submit" class="btn btn-dark btn-sm mt-2">Submit</button>
</form>
</div>

@endsection