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
    <form method="POST" action="{{url('Add-Data/submit') }}">
        @csrf
        <div>
            <div class="row mb-1">
                <div class="col-sm">
                    <label for="Service_Name">Service Name</label><sup class="text-danger">*</sup>
                    <input type="text" class="form-control form-control-sm" placeholder="Service Name" required
                        name="Service_Name">
                </div>
                <div class="col">
                    <label for="Company_ID">Company Name</label><sup class="text-danger">*</sup>
                    <select name="Company_ID" id="" class="form-control form-control-sm">
                        <option selected> Choose..</option>
                        @foreach($select as $selects)
                            @if($selects->Company_ID>=2)
                                <option value="{{$selects->Company_ID}}">{{$selects->Company_Name}}</option>
                            @else
                                <option value="{{$selects->Company_ID}}">{{$selects->Company_Name}}</option>
                             @endif 
                         @endforeach
                    </select>
                </div>
            </div>
            <div class="row mb-1">
              <div class=" col">
                <label for="Service_Input_Type">Service Input Type </label><sup class="text-danger">*</sup>
                <select name="Service_Input_Type" id="" class="form-control form-control-sm">
                    <option selected> Choose..</option>
                    @foreach($input as $select)
                    <option value="{{$select->Service_Type_ID}}">{{$select->Service_Type_Name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm">
                <label for="Service_Data">Service Data</label>
                <textarea name="Service_Data" id="Service_Data" cols="30" rows="1"  class="form-control form-control-sm"></textarea>
            </div>
        </div>
</div>

<button type="submit" class="btn btn-dark mt-2 btn-sm" id="btn">Submit</button>

</form>
</div>

@endsection