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
    <strong style="font-size: 14px">Display Configuration</strong><hr class="mt-1 w-50">
    <form action="{{ url('Admin-Display-Input/submit')}}" method="POST">
        @csrf
        <div class="row mt-4">
            <div class="col-sm">
                <label for="Device_Name">Display Name</label>
                <input required type="text" name="Device_Name" class="form-control form-control-sm">
            </div>
            <div class="col">
                <label for="Company_ID">Company Name</label>
                <select name="Company_ID" id="" class="form-control form-control-sm">
                    @foreach($select as $selects)
                            <option value="{{$selects->Company_ID}}" selected>{{$selects->Company_Name}}</option>
                     @endforeach
                </select>
            </div>
            <div class="col">
                <label for="Device_Type_ID">Device Type</label>
                <select required name="Device_Type_ID" id="" class="form-control form-control-sm">
                    <option value=""> Choose..</option>
                    @foreach($input as $select)
                    <option value="{{$select->Device_Type_ID}}">{{$select->Device_Type_Name}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <label for="Device_FrameHeight">Frame Height</label>
                <input required type="number" name="Device_FrameHeight" class="form-control form-control-sm">
            </div>
            <div class="col-sm">
                <label for="Device_FrameWidth">Frame Width</label>
                <input required type="number" name="Device_FrameWidth" class="form-control form-control-sm">
            </div>
            <div class="col">
                <label for="Device_Cols">No. Columns</label>
                <input required type="number" name="Device_Cols" class="form-control form-control-sm">
            </div>
            <div class="col">
                <label for="Device_Rows">No. Rows</label>
                <input required type="number" name="Device_Rows" class="form-control form-control-sm">
            </div>
        </div>
        <div class="row">
            <div class="col">
                <label for="Device_Frame_Xpos">Frame XPos</label>
                <input required type="number" name="Device_Frame_Xpos" class="form-control form-control-sm">
            </div>
            <div class="col">
                <label for="Device_Frame_Ypos">Frame YPos</label>
                <input required type="number" name="Device_Frame_Ypos" class="form-control form-control-sm">
            </div>
            <div class="col">
                <label for="Device_Frame_BGColor">Frame BG Color</label>
                <input required type="color" name="Device_Frame_BGColor" class="form-control form-control-sm">
            </div>
            <div class="col">
                <label for="Device_Frame_HeadColor">Frame Header Color</label>
                <input required type="color" name="Device_Frame_HeadColor" class="form-control form-control-sm">
            </div>
            
            {{-- <div class="col">
                <label for="Device_Frame_Image_Path">Frame BG Image Path</label>
                <select name="Device_Frame_Image_Path" id="" class="form-control form-control-sm">
                    <option value=""></option>
                    @foreach($matchingFiles as $file)
                    <option value="{{$file}}"><?php echo basename($file) ?></option>
                    @endforeach
                </select>
            </div> --}}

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
@endsection