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
    <form action="{{url('Add-Program/submit')}}" method="POST">
        @csrf
        <div class="row">
            <div class="col-sm">
                <label for="Program_Name">Program Name</label>
                <input required type="text" name="Program_Name" class="form-control form-control-sm ">
            </div>
            <div class="col">
                <label for="Company_ID">Company Name</label><sup class="text-danger">*</sup>
                <select required  name="Company_ID" id="" class="form-control form-control-sm">
                    <option selected value="">Choose...</option>
                    @foreach($input as $select)
                    <option value="{{$select->Company_ID}}">{{$select->Company_Name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col">
                <label for="State">State</label>
                <select required name="State" id="" class="form-control form-control-sm">
                    <option selected value="">choose...</option>
                    <option value="0">Able</option>
                    <option value="1">Disabled</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-dark btn-sm mt-2">Submit</button>
    </form>
</div>
@endsection