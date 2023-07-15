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
<a href="javascript:history.back()"class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>

 
<div class="card p-3">
    <form action="Update-Display/{{$input->Publish_ID}}" method="POST">
        @method('PUT')
        @csrf
        <div class="row">
            <div class="col">
                <label for="Device_ID ">Device Name</label>
            <select name="Device_ID" id="" class="form-control form-control-sm">
                        @foreach($device as $selects)
                        @if($selects->Device_ID==$input->Device_ID)
                        <option value="{{$selects->Device_ID}}" selected class="bg-secondary text-light text-bold">
                            {{$selects->Device_Name}}</option>
                        @else
                        <option value="{{$selects->Device_ID}}">{{$selects->Device_Name}}</option>
                        @endif
                        @endforeach
            </select>
        </div>
        <div class="col">
            <label for="Company_ID">Company Name</label>
            <select name="Company_ID" id="" class="form-control form-control-sm">
                         @foreach($company as $selects)
                         @if($selects->Company_ID==$input->Company_ID)
                        <option value="{{$selects->Company_ID}}" selected class="bg-secondary text-light text-bold">
                            {{$selects->Company_Name}}</option>
                        @else
                        <option value="{{$selects->Company_ID}}">{{$selects->Company_Name}}</option>
                        @endif
                        @endforeach
                </select>
            </div>
            <div class="col">
                <label for="Program_ID">Program Name</label>
                <select name="Program_ID" id="" class="form-control form-control-sm">
                @foreach($program as $selects)
                @if($selects->Program_ID==$input->Program_ID)
               <option value="{{$selects->Program_ID}}" selected class="bg-secondary text-light text-bold">
                   {{$selects->Program_Name}}</option>
               @else
                    @if($selects->State==0)
                    <option value="{{$selects->Program_ID}}">{{$selects->Program_Name}}</option>
                    @endif    
               @endif
               @endforeach
            </select>
        </div>
    </div>
    <button type="submit" class="btn btn-dark btn-sm mt-2">Submit</button>
</form>
</div>
@endsection