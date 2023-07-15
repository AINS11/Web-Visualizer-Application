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

  input.disabled {
    pointer-events: none;
    cursor: default;
    color: rgb(180, 176, 176);
  }

  select.disabled {
    pointer-events: none;
    cursor: default;
    color: rgb(180, 176, 176);
  }
</style>
<a href="javascript:history.back()" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>
<div class="card p-3">
  <form method="POST" action="/update/{{$edit->id}}">
    @method ('PUT')
    @csrf
    <div class="row mb-1">
      <div class="col-sm">
        <label for="name">User Name</label><sup class="text-danger">*</sup>
        <input type="text" class="form-control form-control-sm @error('name') is-invalid @enderror" id="name"
          placeholder="Name" required name="name" value="{{$edit->name}}">
        @error('name')
        <p class="text-danger text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>
      <div class="col-sm">
        <label for="phone">User Contact No.</label>
        <input type="number" class="form-control form-control-sm id=" phone" placeholder="Phone No." name="phone"
          value="{{$edit->phone}}">
        @error('phone')
        <p class="text-danger text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>
    </div>
    <div class="row mb-1">

      <div class="col-sm">
        <label for="email">Email</label><sup class="text-danger">*</sup>
        <input type="email" class="form-control form-control-sm disabled @error('email') is-invalid @enderror"
          id="email" placeholder="Email" required name="email" value="{{$edit->email}}">
        @error('email')
        <p class="text-danger text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>
      <div class="col">
        <label for="Role">Role</label>
        <select id="Role" class="form-control form-control-sm " name="Role">
          @if($edit->User_Role==2)
          <option selected class="bg-secondary text-light text-bold" value="2">Admin</option>
          @elseif($edit->User_Role>2)
          @foreach ($access as $item)
          @if($item->Access_ID==$edit->Access_ID)
          <option selected class="text-dark text-bold" value="{{$item->Access_ID}}">{{$item->Access_Name}}</option>
          @else
          <option class="text-dark text-bold" value="{{$item->Access_ID}}">{{$item->Access_Name}}</option>
          @endif
          @endforeach
          @endif
          </option>
        </select>
      </div>

      {{-- <div class="col">
        <label for="User_Removable">User Removable</label>
        <select id="User_Removable" class="form-control form-control-sm " name="User_Removable">
          @if($edit->User_Removable==0)
          <option selected class="bg-secondary text-light text-bold" value="0">No</option>
          <option value="1">Yes</option>
          @elseif($edit->User_Removable==1)
          <option selected class="bg-secondary text-light text-bold" value="1">Yes</option>
          <option value="0">No</option>
          @endif
          </option>
        </select>
      </div> --}}

    </div>
    <div class="row mb-1">
      <div class="col-sm">
        <label for="password">Password</label><sup class="text-danger">*</sup>
        <input type="password" oninput="check()" class="form-control form-control-sm " id="password"
          placeholder="password" name="password" autocomplete="current-password">
      </div>

      <div class="col-sm">
        <label for="password">Confirm Password</label><sup class="text-danger">*</sup>
        <input type="password" oninput="check()" class="form-control form-control-sm " id="password2"
          placeholder="Password" name="password_confirmation" autocomplete="current-password">
      </div>
    </div>
    <div class="row ">
      <div class="col-sm">
        <label for="inputZip">Description</label>
        <textarea name="Description" id="Description" cols="40" rows="1"
          class="form-control form-control-sm">{{$edit->Description}}</textarea>
      </div>
    </div>
    <button type="submit" class="btn btn-dark mt-2 btn-sm" id="btn">Submit</button>
  </form>
</div>


<script>
  function check(){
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