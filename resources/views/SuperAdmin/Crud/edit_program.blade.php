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
    <form action="Update-Program/{{$input->Program_ID}}" method="POST">
        @method('PUT')
        @csrf
        <div class="row">
            <div class="col-sm">
                <label for="Program_Name">Program Name</label>
                <input required type="text" name="Program_Name" class="form-control form-control-sm" value="{{$input->Program_Name}}">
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
                <label for="State">State</label>
                <select name="State" id="" class="form-control form-control-sm">
                    @if($input->State==0)
                    <option value="0" selected>Enable</option>
                    <option value="1">Disabled</option>
                    @else
                    <option value="0" >Enable</option>
                    <option value="1" selected>Disabled</option>
                    @endif
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-dark btn-sm mt-2">Submit</button>
    </form>
</div>
@endsection