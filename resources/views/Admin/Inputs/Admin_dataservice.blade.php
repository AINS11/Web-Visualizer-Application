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
    <form method="POST" action="{{url('Admin-Add-Data/submit') }}">
        @csrf
        <div>
            <div class="row mb-1">
                <div class="col-sm">
                    <label for="Service_Name">Service Name</label><sup class="text-danger">*</sup>
                    <input required type="text" class="form-control form-control-sm" placeholder="Service Name" required
                        name="Service_Name">
                </div>
                <div class="col">
                    <label for="Company_ID">Company Name</label><sup class="text-danger">*</sup>
                    <select name="Company_ID" id="" class="form-control form-control-sm">
                        @foreach($select as $selects)
                            @if($selects->Company_ID=Auth::user()->Company_ID)
                                <option value="{{$selects->Company_ID}}" selected>{{$selects->Company_Name}}</option>
                             @endif 
                         @endforeach
                    </select>
                </div>
            </div>
            <div class="row mb-1"">
              <div class=" col">
                <label for="Service_Input_Type">Service Input Type </label><sup class="text-danger">*</sup>
                <select required name="Service_Input_Type" id="" class="form-control form-control-sm">
                    <option selected value=""> Choose..</option>
                    @foreach($input as $select)
                    <option value="{{$select->Service_Type_ID}}">{{$select->Service_Type_Name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm">
                <label for="Service_Data">Service Data</label>
                <textarea name="Service_Data" id="" cols="30" rows="1" class="form-control form-control-sm"></textarea>
                {{-- <input type="text" class="form-control form-control-sm" name="Service_Data"> --}}
            </div>
        </div>
</div>

<button type="submit" class="btn btn-dark mt-2 btn-sm" id="btn">Sumbit</button>

</form>
</div>

@endsection