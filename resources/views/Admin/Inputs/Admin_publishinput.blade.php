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
    <form action="{{url('Admin-Add-Publish/submit')}}" method="POST">
        @csrf
        <div class="row">
            <div class="col-sm">
                <label for="Device_ID ">Device Name</label>
            <select required name="Device_ID" id="" class="form-control form-control-sm">
                <option selected value="">Choose...</option>
                @foreach($device as $select)
                    <option value="{{$select->Device_ID}}">{{$select->Device_Name}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm">
            <label for="Company_ID">Company Name</label>
            <select name="Company_ID" id="" class="form-control form-control-sm">
                @foreach($company as $selects)
                    <option value="{{$selects->Company_ID}}" selected>{{$selects->Company_Name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm">
                <label for="Program_ID">Program Name</label>
                <select required name="Program_ID" id="" class="form-control form-control-sm">
                <option selected value="">Choose...</option>
                @foreach($program as $select)
                    @if($select->State==0)
                    <option value="{{$select->Program_ID}}">{{$select->Program_Name}}</option>
                    @endif    
                @endforeach
            </select>
        </div>
    </div>
    <button type="submit" class="btn btn-dark btn-sm mt-2">Submit</button>
</form>
</div>

@endsection