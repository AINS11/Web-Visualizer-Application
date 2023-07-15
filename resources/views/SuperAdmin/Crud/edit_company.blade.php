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

@php
use Carbon\Carbon;
@endphp
<div class="card p-3">

  <form method="POST" action="Companyupdate/{{$input->Company_ID}}">
    @method ('PUT')
    @csrf
    <div class="row mb-1">
      <div class="col-sm">
        <label for="Company_Name">Company Name</label><sup class="text-danger">*</sup>
        <input required type="text"
          class="form-control form-control-sm disabled @error('Company_Name') is-invalid @enderror" id="Company_Name"
          required name="Company_Name" value="{{$input->Company_Name}}">
        @error('Company_Name')
        <p class="text-danger text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>
      <div class="col-sm">
        <label for="Company_Contact_No">Company Contact No.</label>
        <input type="number" class="form-control form-control-sm" id="Company_Contact_No" name="Company_Contact_No"
          value="{{$input->Company_Contact_No}}">
      </div>
    </div>
    <div class="row mb-1"">
    <div class=" col-sm">
      <label for="Company_Email">Company Email</label><sup class="text-danger">*</sup>
      <input required type="email"
        class="form-control form-control-sm  disabled @error('Company_Email') is-invalid @enderror" id="Company_Email"
        required name="Company_Email" value="{{$input->Company_Email}}">
      @error('Company_Email')
      <p class="text-danger text-xs mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div class=" col-sm">
      <label for="Company_Address">Company Address</label>
      <input  type="text"
        class="form-control form-control-sm  id="Company_Address"
         name="Company_Address" value="{{$input->Company_Address}}">
    </div>

    <div class="col">
      <label for="Company_Account_Expiry">Account Expiry</label>
      <select required name="Company_Account_Expiry" class="form-control form-control-sm" onclick="check()"
        id="Company_Account_Expiry">
        <option value="0">Choose..</option>
        @if($check=="2050-12-31")
          <option value="0" selected>life Time</option>
          <option value="1" >No</option>
        @else
        <option value="0" >life Time</option>
        <option value="1" selected>No</option>
        @endif
      </select>
    </div>
</div>
<div class="row mb-1">
  <div class="col">
    <label for="Company_Account_Validity" id="Name">Account Validity</label>
    <input type="text" id="datepicker" class="form-control form-control-sm" name="Company_Account_Validity"
      value="{{$input->Company_Account_Validity}}">
  </div>
  <div class="col ">
    <label for="Suspend" id="name1">Account Suspend</label>
    <select name="Suspend" class="form-control form-control-sm">
      @if($input->Company_Account_Suspend==0 OR Carbon::now()->gt($input->Company_Account_Validity))
      <option value="0" selected>Yes</option>
      <option value="1">No</option>
      @else
      <option value="0">Yes</option>
      <option value="1" selected>No</option>
      @endif
    </select>
  </div>
</div>

<button type="submit" class="btn btn-dark mt-2 btn-sm">Submit</button>

</form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>
  function check(){
  var check=document.getElementById("Company_Account_Expiry");
  if(check.value==0){
    document.getElementById("datepicker").style.pointerEvents= "none";
    document.getElementById("datepicker").style.cursor= "default";
    document.getElementById("datepicker").style.color= "rgb(180, 176, 176)";

    document.getElementById("Suspend").style.pointerEvents= "none";
      document.getElementById("Suspend").style.cursor= "default";
      document.getElementById("Suspend").style.color= "rgb(180, 176, 176)";

    document.getElementById("Name").style.color= "rgb(180, 176, 176)";
    document.getElementById("name1").style.color= "rgb(180, 176, 176)";
  }
  else{ 
    document.getElementById("datepicker").style.pointerEvents= "stroke";
    document.getElementById("datepicker").style.color= "black";
    document.getElementById("datepicker").style.cursor= "pointer";
    document.getElementById("Name").style.color= "#344767";
    document.getElementById("name1").style.color= "#344767";
    
    $( "#datepicker" ).datepicker({ dateFormat: 'yy-mm-dd' }).val();
  }
}
</script>

@endsection