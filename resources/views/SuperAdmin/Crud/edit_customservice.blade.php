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
 
<a href="javascript:history.back()" class="p-2 btn btn-dark "><i class="fa fa-arrow-left p-0"></i></a>


<div class="card p-3">

    <form method="POST" action="Custom-Data-update/{{$input->Custom_Data_Service_ID }}">
        @method ('PUT')
        @csrf
        <div>
            <div class="row mb-1">
                <div class="col-sm">
                    <label for="Custom_Service_Name">Custom Service Name</label><sup class="text-danger">*</sup>
                    <input required type="text" class="form-control form-control-sm" placeholder="Service Name" required
                        name="Custom_Service_Name" value="{{$input->Custom_Service_Name}}">
                </div>
                <div class="col">
                    <label for="Company_ID">Company Name</label><sup class="text-danger">*</sup>
                    <select name="Company_ID" id="" class="form-control form-control-sm">
                        @foreach($select as $selects)
                        @if($selects->Company_ID==$input->Company_ID)
                        <option value="{{$selects->Company_ID}}" selected class="bg-secondary text-light text-bold">
                            {{$selects->Company_Name}}</option>
                        @else
                        <option value="{{$selects->Company_ID}}">{{$selects->Company_Name}}</option>
                        @endif
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row mb-1">
                <div class=" col">
                    <label for="Service_Data_Pull_Method">Service Data Pull Method </label><sup
                        class="text-danger">*</sup>
                    <select name="Service_Data_Pull_Method" class="form-control form-control-sm ">
                        @if($input->Service_Data_Pull_Method==0)
                        <option value="0" selected>Get</option>
                        <option value="1">Post</option>
                        @else
                        <option value="1" selected>Post</option>
                        <option value="0">Get</option>
                        @endif
                    </select>
                </div>
                <div class="col-sm">
                    <label for="Service_Data_Header">Custom Service Data Header</label>
                    <textarea required name="Service_Data_Header" id="" cols="10" rows="1" class="form-control form-control-sm ">{{$input->Service_Data_Header}}</textarea>
                </div>
                <div class="col-sm">
                    <label for="Service_Data_Request_Content">Service Data Request Content</label>
                    {{-- <input type="text" name="Service_Data_Request_Content" class="form-control form-control-sm "
                        value=""> --}}
                        <textarea required name="Service_Data_Request_Content" id="" cols="10" rows="1" class="form-control form-control-sm ">{{$input->Service_Data_Request_Content}}</textarea>    
                </div>
            </div>
            <div class="row mb-1">
                <div class="col-sm">
                    <label for="Cron_Method">Cron Method</label>
                    <input required type="text" name="Cron_Method" class="form-control form-control-sm "
                        value="{{$input->Cron_Method}}">
                </div>
                <div class="col-sm">
                    <label for="Custom_API_URL">Custom API URL</label>
                    <input required type="text" name="Custom_API_URL" class="form-control form-control-sm "
                        value="{{$input->Custom_API_URL}}">
                </div>
            </div>
        </div>

<button type="submit" class="btn btn-dark mt-2 btn-sm">Sumbit</button>

</form>
</div>

@endsection