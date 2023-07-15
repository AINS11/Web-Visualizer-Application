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
    <form method="POST" action="/Device-Update/{{$edit->Device_ID}}">
        @method ('PUT')
        @csrf
        <div class="row mb-1">
            <div class="col-sm">
                <label for="Device_Name">Device Name</label>
                <input required type="text" name="Device_Name" class="form-control form-control-sm" value="{{$edit->Device_Name}}">
            </div>
            <div class="col">
                <label for="Device_Type_ID">Device Type</label>
                <select name="Device_Type_ID" id="" class="form-control form-control-sm">
                    @foreach($input as $select)
                        @if($edit->Device_ID==$select->Device_ID)
                        <option value="{{$select->Device_Type_ID}}" selected>{{$select->Device_Type_Name}}
                        @endif
                        <option value="{{$select->Device_Type_ID}}">{{$select->Device_Type_Name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm">
                <label for="Device_FrameHeight">Frame Height</label>
                <input required type="number" name="Device_FrameHeight" class="form-control form-control-sm" value="{{$edit->Device_FrameHeight}}">
            </div>
            <div class="col-sm">
                <label for="Device_FrameWidth">Frame Width</label>
                <input required type="number" name="Device_FrameWidth" class="form-control form-control-sm" value="{{$edit->Device_FrameWidth}}">
            </div>
            
            
        </div>
        <div class="row mb-1">
            <div class="col">
                <label for="Device_Frame_Xpos">Frame XPos</label>
                <input required type="number" name="Device_Frame_Xpos" class="form-control form-control-sm" value="{{$edit->Device_Frame_Xpos}}">
            </div>
            <div class="col">
                <label for="Device_Frame_Ypos">Frame YPos</label>
                <input required type="number" name="Device_Frame_Ypos" class="form-control form-control-sm" value="{{$edit->Device_Frame_Ypos}}">
            </div>
            <div class=" col">
            <label for="Device_Frame_BGColor">Frame BG Color</label>
            <input type="color" name="Device_Frame_BGColor" class="form-control form-control-sm" value="{{$edit->Device_Frame_BGColor}}">
        </div>
            <div class=" col">
            <label for="Device_Frame_HeadColor">Frame Header Color</label>
            <input type="color" name="Device_Frame_HeadColor" class="form-control form-control-sm" value="{{$edit->Device_Frame_HeadColor}}">
        </div>
        <div class="col">
            <label for="Device_Cols">No. Column</label>
            <input required type="number" name="Device_Cols" class="form-control form-control-sm" value="{{$edit->Device_Cols}}">
        </div>
        <div class="col">
            <label for="Device_Rows">No. Rows</label>
            <input required type="number" name="Device_Rows" class="form-control form-control-sm" value="{{$edit->Device_Rows}}">
        </div>
        {{-- <div class="col">
            <div class="col">
                <label for="Device_Frame_Image_Path">Frame BG Image Path</label>
                <select name="Device_Frame_Image_Path" id="" class="form-control form-control-sm">
                    
                    @foreach($matchingFiles as $file)
                        @if($edit->Device_Frame_Image_Path==$file)

                        <option value="{{$file}}" selected><?php echo basename($file) ?></option>
                        @else
                        <option value="{{$file}}"><?php echo basename($file) ?></option>
                        @endif
                    @endforeach
                </select>
            </div>
        </div> --}}
</div>
<div class="row ">
    <div class="col">
        <label for="Device_Description">Frame Description</label>
        <textarea class="form-control form-control-sm" rows="1" name="Device_Description">{{$edit->Device_Description}}</textarea>
    </div>
</div>
</div>

<button type="submit" class="btn btn-dark mt-2 btn-sm" id="btn">Submit</button>
</form>
</div>
@endsection