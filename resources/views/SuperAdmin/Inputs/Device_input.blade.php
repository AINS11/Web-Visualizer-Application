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
    <form action="{{ url('Device-Input/submit')}}" method="POST">
        @csrf
        <div class="row">
            <div class="col-sm">
                <label for="Device_Name">Device Name</label>
                <input type="text" required name="Device_Name" class="form-control form-control-sm">
            </div>
            <div class="col">
                <label for="Company_ID">Company Name</label>
                <select required name="Company_ID" id="" class="form-control form-control-sm">
                    <option selected value=""> Choose..</option>
                    @foreach($select as $selects)
                        @if($selects->Company_ID==Auth::user()->Company_ID)
                            <option value="{{$selects->Company_ID}}">{{$selects->Company_Name}}</option>
                        @else
                            <option value="{{$selects->Company_ID}}">{{$selects->Company_Name}}</option>
                         @endif 
                     @endforeach
                </select>
            </div>
            <div class="col">
                <label for="Device_Type_ID">Device Type</label>
                <select required name="Device_Type_ID" class="form-control form-control-sm">
                    <option selected value=""> Choose..</option>
                    @foreach($input as $select)
                    <option value="{{$select->Device_Type_ID}}">{{$select->Device_Type_Name}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <label for="Device_FrameHeight">Frame Height</label>
                <input type="number" required name="Device_FrameHeight" class="form-control form-control-sm">
            </div>
            <div class="col-sm">
                <label for="Device_FrameWidth">Frame Width</label>
                <input type="number" required name="Device_FrameWidth" class="form-control form-control-sm">
            </div>
            <div class="col">
                <label for="Device_Cols">No. Columns</label>
                <input type="number" required name="Device_Cols" class="form-control form-control-sm">
            </div>
            <div class="col">
                <label for="Device_Rows">No. Rows</label>
                <input type="number" required name="Device_Rows" class="form-control form-control-sm">
            </div>
        </div>
        <div class="row">
            <div class="col">
                <label for="Device_Frame_Xpos">Frame XPos</label>
                <input type="number" required name="Device_Frame_Xpos" class="form-control form-control-sm">
            </div>
            <div class="col">
                <label for="Device_Frame_Ypos">Frame YPos</label>
                <input type="number" required name="Device_Frame_Ypos" class="form-control form-control-sm">
            </div>
            <div class="col">
                <label for="Device_Frame_BGColor">Frame BG Color</label>
                <input type="color" name="Device_Frame_BGColor" class="form-control form-control-sm">
            </div>
            <div class="col">
                <label for="Device_Frame_HeadColor">Frame Header Color</label>
                <input type="color" name="Device_Frame_HeadColor" class="form-control form-control-sm">
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <label for="Device_Description">Frame Description</label>
                <textarea class="form-control form-control-sm" rows="1" name="Device_Description"></textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-dark btn-sm mt-2">Submit</button>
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