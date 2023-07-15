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
    <form method="POST" action="{{route ('companyinput') }}">
        @csrf
        <div>
          <div class="row mb-1">
            <div class="col-sm">
              <label for="Company_Name">Company Name</label><sup class="text-danger">*</sup>
              <input type="text" class="form-control form-control-sm @error('Company_Name') is-invalid @enderror" id="name"
                placeholder="Company Name" required name="Company_Name" value="{{old('Company_Name')}}">
              @error('Company_Name')
              <p class="text-danger text-xs mt-1">{{ $message }}</p>
              @enderror
            </div>
            <div class="col-sm">
              <label for="Company_Contact_No">Company Contact No.</label>
              <input type="number" class="form-control form-control-sm " id="Company_Contact_No" 
                name="Company_Contact_No" value="{{old('Company_Contact_No')}}">
            </div>
          </div>
          <div class="row mb-1"> 
              <div class=" col-sm">
            <label for="Company_Email">Company Email</label><sup class="text-danger">*</sup>
            <input type="email" class="form-control form-control-sm @error('Company_Email') is-invalid @enderror" id="Company_Email"
              placeholder="Company Email" required name="Company_Email" value="{{old('Company_Email')}}">
            @error('Company_Email')
            <p class="text-danger text-xs mt-1">{{ $message }}</p>
            @enderror
          </div>
          <div class="col">
            <label for="Company_Account_Expiry">Account Expiry</label>
            <select name="Company_Account_Expiry" class="form-control form-control-sm" required onclick="check()" id="Company_Account_Expiry">
              <option selected value="">Choose..</option>
              <option value="0">life Time</option>
              <option value="1">No</option>
          </select>
        </div>
          <div class="col">
            <label for="Company_Account_Validity" id="Name">Account Validity</label>
            <input type="text" id="datepicker"  class="form-control form-control-sm" name="Company_Account_Validity">
        </div>
        <div class="col ">
            <label for="Company_Account_Suspend" id="Name1">Account Suspend</label>
            <select name="Company_Account_Suspend" class="form-control form-control-sm"  id="Suspend">
                <option value="">Choose..</option>
                <option value="0">Yes</option>
                <option value="1">No</option>
            </select>
        </div>
          
        {{-- <div class="col">
            <label for="password">Password</label><sup class="text-danger">*</sup>
            <input type="password" class="form-control form-control-sm @error('password') is-invalid @enderror"
              id="password" placeholder="password" required name="password" autocomplete="current-password">
          </div>
    
          <div class="col">
            <label for="password">Confirm Password</label><sup class="text-danger">*</sup>
            <input type="password" class="form-control form-control-sm @error('password') is-invalid @enderror"
              id="password" placeholder="Password" required name="password_confirmation" autocomplete="current-password">
            @error('password')
            <p class="text-danger text-xs mt-1">{{ $message }}</p>
            @enderror
          </div> --}}

        
        
        </div>
        <div class="row ">
          <div class="col-sm">
            <label for="Company_Password">Password</label><sup class="text-danger">*</sup>
            <input type="password"  oninput="check1()"
              class="form-control form-control-sm @error('Company_Password') is-invalid @enderror" id="password"
              placeholder="Company Password" required name="Company_Password" autocomplete="current-password">
          </div>
    
          <div class="col-sm">
            <label for="Company_Password">Confirm Password</label><sup class="text-danger">*</sup>
            <input type="password"  oninput="check1()"
              class="form-control form-control-sm" id="password2"
              placeholder="Confirm Password" required name="password_confirmation" autocomplete="current-password">
          </div>
        
          <div class="col">
            <label for="Company_Latitude">Company Latitude</label>
            <input type="number"  name="Company_Latitude" id="Company_Latitude" 
            class="form-control form-control-sm" value="{{old('Company_Latitude')}}"></input>
          </div>
          <div class="col">
            <label for="Company_Longitude">Company Longitude</label>
            <input type="number"  name="Company_Longitude" id="Company_Longitude" 
              class="form-control form-control-sm" value="{{old('Company_Longitude')}}"></input>
          </div>
          
        <div class="row">
          <div class=" col-sm">
            <label for="Company_Address">Company Address</label>
            <input type="text" class="form-control form-control-sm" id="Company_Address"
              placeholder="Company Address" name="Company_Address" value="{{old('Company_Address')}}">  
          </div>
          <div class="col-sm">
            <label for="Description">Description</label>
            <textarea name="Description" id="Description" cols="40" rows="1"
              class="form-control form-control-sm"></textarea>
          </div>
        </div>
        </div>
    
        <button type="submit" class="btn btn-dark mt-2 btn-sm" id="btn">Sumbit</button>
    
      </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
  <script>

  function check(){
    var check=document.getElementById("Company_Account_Expiry");
    if(check.value==0){
      // document.getElementById("datepicker").defaultValue = " ";
      document.getElementById("datepicker").style.pointerEvents= "none";
      document.getElementById("datepicker").style.cursor= "default";
      document.getElementById("datepicker").style.color= "rgb(180, 176, 176)";
      
      // document.getElementById("Suspend").defaultValue = "1";
      document.getElementById("Suspend").style.pointerEvents= "none";
      document.getElementById("Suspend").style.cursor= "default";
      document.getElementById("Suspend").style.color= "rgb(180, 176, 176)";
      
      document.getElementById("Name").style.color= "rgb(180, 176, 176)";
      document.getElementById("Name1").style.color= "rgb(180, 176, 176)";

      $( "#datepicker" ).datepicker({ dateFormat: 'yy-mm-dd' }).val();
    }
    else{
      document.getElementById("datepicker").style.pointerEvents= "stroke";
      document.getElementById("Name").style.color= "#23324a";
      document.getElementById("datepicker").style.cursor= "pointer";

      document.getElementById("Suspend").style.pointerEvents= "stroke";
      document.getElementById("Name1").style.color= "#23324a";
      document.getElementById("Suspend").style.cursor= "pointer";

      $( "#datepicker" ).datepicker({ dateFormat: 'yy-mm-dd' }).val();
    }
  }


  function check1(){
var pw1 = document.getElementById("password").value;  
var pw2 = document.getElementById("password2").value;

 if(pw1 != pw2){
  document.getElementById("password").style.borderColor="red";
  document.getElementById("password2").style.border="1px solid red";
  document.getElementById("btn").style.pointerEvents= "none";
  document.getElementById("btn").style.cursor= "default";
  document.getElementById("btn").style.backgroundColor= "rgb(180, 176, 176)";
}
else{
  document.getElementById("password").style.borderColor="#d2d6da";
  document.getElementById("password2").style.borderColor="#d2d6da";
  document.getElementById("btn").style.pointerEvents= "stroke";
  document.getElementById("btn").style.cursor= "pointer";
  document.getElementById("btn").style.backgroundColor= "#344767";

}
}
  
  </script>

@endsection