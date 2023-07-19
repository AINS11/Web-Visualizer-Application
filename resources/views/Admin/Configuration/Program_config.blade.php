@extends('layouts.user_type.auth')
@section('content')


<a href="javascript:history.back()" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>

<style>
    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        margin: 0;
    }

    #mydiv {
        position: absolute;
        z-index: 9;
        width: 300px;
        background-color: #f1f1f1;
        text-align: center;
        border: 2px solid #344767;
    }
    #mydivheader {
        padding: 4px;
        cursor: move;
        z-index: 10;
        background-color: #344767;
        color: #fff;
    }
</style>


<div class="card p-3">
    <strong style="font-size: 15px">Program Configuration</strong>
    <hr class="mt-1 w-50">

    <div id="mydiv" draggable="true">
        <div id="mydivheader"><i class="fa fa-bars" draggable="true"></i></div>
        <img src="../assets/img/table.png" style="width:100%; height:150px" draggable="true"/>
    </div>


    <form action="/Submit/{{$program->Program_ID}}" method="Post">
        @csrf
        <div class="row mt-4 mb-5">
            <div class="col">
                <label for="Program_ID">Program Name</label>
                <select name="Program_ID" id="" class="form-control form-control-sm">
                    <option value="{{$program->Program_ID}}">{{$program->Program_Name}}</option>
                </select>
            </div>
            @if(empty($page[0]->Page_Name))
            <div class="col-sm">
                <label for="Page_Name">Page Name</label>
                <input type="text" class="form-control form-control-sm" name="Page_Name" required value="">
            </div>
            @else
            <div class="col-sm">
                <label for="Page_Name">Page Name</label>
                <input type="text" class="form-control form-control-sm" name="Page_Name" required
                    value="{{$page[0]->Page_Name}}">
            </div>
            @endif
            <div class="col-sm">
                <label for="Page_Template_ID">Page Template</label>
                <select name="Page_Template_ID" id="temp" onchange="dos()" class="form-control form-control-sm">
                    @if(empty($page[0]->Page_Template_ID))
                    @foreach ($template as $item)
                    <option value="{{$item->Template_ID}}">{{$item->Template_Name}}</option>
                    @endforeach
                    @else
                    @foreach ($template as $item)
                    @if($item->Template_ID==$page[0]->Page_Template_ID)
                    <option value="{{$item->Template_ID}}" selected>{{$item->Template_Name}}</option>
                    @else
                    <option value="{{$item->Template_ID}}">{{$item->Template_Name}}</option>
                    @endif
                    @endforeach
                    @endif
                </select>
            </div>
        </div>

        <strong style="font-size: 14px">Page Configuration</strong>
        <hr class="mt-1 w-50 ">

        <div class="row mt-4 mb-3">
            <div class="col-sm">
                <label for="Page_Header">Page Head</label>
                <select name="Page_Header" id="Page_Header" class="form-control form-control-sm">
                    <option value="1">Yes</option>
                    <option value="0">No</option>
                </select>
            </div>


            @if(empty($page[0]->Page_Header_Name))
            <div class="col-sm">
                <label for="Page_Header_Name">Page Header Name</label>
                <input required type="text" class="form-control form-control-sm" name="Page_Header_Name" value="">
            </div>
            @else
            <div class="col-sm">
                <label for="Page_Header_Name">Page Header Name</label>
                <input required type="text" class="form-control form-control-sm" name="Page_Header_Name"
                    value="{{$page[0]->Page_Header_Name}}">
            </div>
            @endif
            @if(empty($page[0]->Page_Header_Color))
            <div class="col">
                <label for="Page_Header_Color">Page Header Color</label>
                <input type="color" name="Page_Header_Color" class="form-control form-control-sm">
            </div>
            @else
            <div class="col">
                <label for="Page_Header_Color">Page Header Color</label>
                <input type="color" name="Page_Header_Color" class="form-control form-control-sm"
                    value="{{ $page[0]->Page_Header_Color}}">
            </div>
            @endif
        </div>
        <div class="row mb-2">
            @if(empty($page[0]->Page_Header_Size))
            <div class="col">
                <div class="col">
                    <label for="Page_Header_Size">Page Header Size</label>
                    <input required type="number" name="Page_Header_Size" class="form-control form-control-sm">
                </div>
            </div>
            @else
            <div class="col">
                <div class="col">
                    <label for="Page_Header_Size">Page Header Size</label>
                    <input type="number" name="Page_Header_Size" class="form-control form-control-sm"
                        value="{{$page[0]->Page_Header_Size}}">
                </div>
            </div>
            @endif
            @if(empty($page[0]->Page_Header_XPos))
            <div class="col">
                <div class="col">
                    <label for="Page_Header_XPos">Page Header XPos</label>
                    <input type="number" min="0" name="Page_Header_XPos" value="0" class="form-control form-control-sm">
                </div>
            </div>
            @else
            <div class="col">
                <div class="col">
                    <label for="Page_Header_XPos">Page Header XPos</label>
                    <input required type="number" min="0" name="Page_Header_XPos" class="form-control form-control-sm"
                        value="{{$page[0]->Page_Header_XPos}}">
                </div>
            </div>
            @endif
            @if(empty($page[0]->Page_Header_YPos))
            <div class="col">
                <div class="col">
                    <label for="Page_Header_YPos">Page Header YPos</label>
                    <input type="number" min="0" name="Page_Header_YPos" value="0" class="form-control form-control-sm">
                </div>
            </div>
            @else
            <div class="col">
                <div class="col">
                    <label for="Page_Header_YPos">Page Header YPos</label>
                    <input required type="number" min="0" name="Page_Header_YPos" class="form-control form-control-sm"
                        value="{{$page[0]->Page_Header_YPos}}">
                </div>
            </div>
            @endif
        </div>
        <div class="row mb-2">
            @if(empty($page[0]->Page_Data_Refresh_Interval))
            <div class="col">
                <label for="Page_Data_Refresh_Interval">Page Data Refresh Interval (in Sec)</label>
                <input required type="number" class="form-control form-control-sm" name="Page_Data_Refresh_Interval">
            </div>
            @else
            <div class="col">
                <label for="Page_Data_Refresh_Interval">Page Data Refresh Interval (in Sec)</label>
                <input required type="number" class="form-control form-control-sm" name="Page_Data_Refresh_Interval"
                    value="{{$page[0]->Page_Data_Refresh_Interval}}">
            </div>
            @endif
            @if(empty($page[0]->Page_Data_Flip_Interval))
            <div class="col">
                <label for="Page_Data_Flip_Interval">Page Data Flip Interval (in Sec)</label>
                <input required type="number" class="form-control form-control-sm" name="Page_Data_Flip_Interval">
            </div>
            @else
            <div class="col">
                <label for="Page_Data_Flip_Interval">Page Data Flip Interval (in Sec)</label>
                <input required type="number" class="form-control form-control-sm" name="Page_Data_Flip_Interval"
                    value="{{$page[0]->Page_Data_Flip_Interval}}">
            </div>
            @endif
        </div>

        <div class="row mb-2">



        </div>

        <div class="row mb-2">
            @if(empty($page[0]->Table_Border_Color))
            <div class="col">
                <label for="Table_Border_Color">Table Border Color</label>
                <input type="color" name="Table_Border_Color" class="form-control form-control-sm">
            </div>
            @else
            <div class="col">
                <label for="Table_Border_Color">Table Border Color</label>
                <input type="color" name="Table_Border_Color" class="form-control form-control-sm"
                    value="{{$page[0]->Table_Border_Color}}">
            </div>
            @endif
            <div class="col">
                <label for="Page_Logo">Page Logo</label>
                <select name="Page_Logo" id="" class="form-control form-control-sm">
                    <option value="OFF">None</option>
                    @foreach($matchingFiles as $file)
                    @if( !empty($page[0]) AND $file==$page[0]->Page_Logo)
                    <option value="{{$file}}" selected>
                        <?php echo basename($file) ?>
                    </option>
                    @else
                    <option value="{{$file}}">
                        <?php echo basename($file) ?>
                    </option>
                    @endif
                    @endforeach
                </select>
            </div>
            <div class="col">
                <label for="Page_Background_image">Page Background Image</label>
                <select name="Page_Background_image" id="" class="form-control form-control-sm">
                    <option value="OFF">None</option>
                    @foreach($matchingFiles as $file)
                    @if(!empty($page[0]) AND $file==$page[0]->Page_Background_image)
                    <option value="{{$file}}" selected>
                        <?php echo basename($file) ?>
                    </option>
                    @else
                    <option value="{{$file}}">
                        <?php echo basename($file) ?>
                    </option>
                    @endif
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row mb-5">
            @if(empty($page[0]->Page_Footer_Name))
            <div class="col">
                <label for="Page_Footer_Name">Page Footer Name</label>
                <input type="text" name="Page_Footer_Name" class="form-control form-control-sm">
            </div>
            @else
            <div class="col">
                <label for="Page_Footer_Name">Page Footer Name</label>
                <input type="text" name="Page_Footer_Name" class="form-control form-control-sm"
                    value="{{ $page[0]->Page_Footer_Name}}">
            </div>
            @endif
            <div class="col">
                <label for="Page_Footer_Scrolling">Enable Scrolling</label>
                <select name="Page_Footer_Scrolling" id="Page_Footer_Scrolling" class="form-control form-control-sm">
                    @if(empty($page[0]->Page_Footer_Scrolling))
                    <option selected value="false">Choose..</option>
                    <option value="true">Yes</option>
                    <option value="false">No</option>
                    @else
                    @if($page[0]->Page_Footer_Scrolling=="true")
                    <option value="true" selected>Yes</option>

                    <option value="false">No</option>
                    @else
                    <option value="false" selected>No</option>
                    <option value="true">Yes</option>

                    @endif
                    @endif
                </select>
            </div>
            @if(empty($page[0]->Page_Footer_Color))
            <div class="col">
                <label for="Page_Footer_Color">Page Footer Color</label>
                <input type="color" name="Page_Footer_Color" class="form-control form-control-sm">
            </div>
            @else
            <div class="col">
                <label for="Page_Footer_Color">Page Footer Color</label>
                <input type="color" name="Page_Footer_Color" class="form-control form-control-sm"
                    value="{{$page[0]->Page_Footer_Color}}">
            </div>
            @endif
        </div>

        <strong style="font-size: 14px">Data Configuration</strong>
        <hr class="mt-1 w-50 ">

        <div class="row mb-2 mt-4">
            <div class="col-sm">
                <label for="Input_Data_Type">Input Data Type</label>
                <select name="Input_Data_Type" id="Input_Data_Type" onclick="check()"
                    class="form-control form-control-sm">
                    @if(!empty($page[0]) AND $page[0]->Input_Data_Type==1)
                    <option value="0">Data Service (Push Service)</option>
                    <option value="1" selected>Custom Data (Pull Service)</option>
                    @elseif(!empty($page[0]) AND $page[0]->Input_Data_Type==0)
                    <option value="0" selected>Data Service (Push Service)</option>
                    <option value="1">Custom Data (Pull Service)</option>
                    @else
                    <option value="0">Data Service (Push Service)</option>
                    <option value="1">Custom Data (Pull Service)</option>
                    @endif
                </select>
            </div>
            <div class="col-sm">
                <label for="Data_Service_ID">Data Service</label>
                {{-- @if(empty($page[0]->Data_Service_ID)) --}}
                <select required name="Data_Service_ID" id="Data_Service_ID" class="form-control form-control-sm">

                </select>
            </div>
        </div>
        <div class="row mb-2">
            @if(empty($page[0]->Data_Font_Size))
            <div class="col">
                <label for="Data_Font_Size">Data Font Size</label>
                <input required type="number" required name="Data_Font_Size" class="form-control form-control-sm">
            </div>
            @else
            <div class="col">
                <label for="Data_Font_Size">Data Font Size</label>
                <input required type="number" name="Data_Font_Size" class="form-control form-control-sm"
                    value="{{$page[0]->Data_Font_Size}}">
            </div>
            @endif
            @if(empty($page[0]->Data_Font_Color))
            <div class="col">
                <label for="Data_Font_Color">Data Font Color</label>
                <input type="color" name="Data_Font_Color" class="form-control form-control-sm">
            </div>
            @else
            <div class="col">
                <label for="Data_Font_Color">Data Font Color</label>
                <input type="color" name="Data_Font_Color" class="form-control form-control-sm"
                    value="{{$page[0]->Data_Font_Color}}">
            </div>
            @endif
        </div>
        <button type="submit" class="btn btn-dark btn-sm mt-2">Submit</button>
    </form>
</div>

<script>
dragElement(document.getElementById("mydiv"));
function dragElement(elmnt) {
var pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
if (document.getElementById(elmnt.id + "header")) {

    document.getElementById(elmnt.id + "header").onmousedown = dragMouseDown;

    
} else {
    elmnt.onmousedown = dragMouseDown;
}

function dragMouseDown(e) {
    e = e || window.event;
    e.preventDefault();

    pos3 = e.clientX;
    pos4 = e.clientY;
    document.onmouseup = closeDragElement;
    document.onmousemove = elementDrag;

}

function elementDrag(e) {
    e = e || window.event;
    e.preventDefault();
    pos1 = pos3 - e.clientX;
    pos2 = pos4 - e.clientY;
    pos3 = e.clientX;
    pos4 = e.clientY;
  
    elmnt.style.top = (elmnt.offsetTop - pos2) + "px";
    elmnt.style.left = (elmnt.offsetLeft - pos1) + "px";
}
function closeDragElement() {
    document.onmouseup = null;
    document.onmousemove = null;
}
}






</script>

<script>
    document.addEventListener("onload", check());
    function check(){
        var see=document.getElementById('Input_Data_Type').value;
        if(see==0){
            document.getElementById('Data_Service_ID').innerHTML="@if(!empty($page[0]->Data_Service_ID))@foreach($Push as $push)@if($push->Service_ID==$page[0]->Data_Service_ID) <option value='{{$push->Service_ID}}' selected><?php echo $push->Service_Name ?></option>@else <option value='{{$push->Service_ID}}'><?php echo $push->Service_Name ?>@endif @endforeach @else @foreach($Push as $push) <option value='{{$push->Service_ID}}' ><?php echo $push->Service_Name ?></option>@endforeach @endif";
        }
        else{   
            document.getElementById('Data_Service_ID').innerHTML="@if(!empty($page[0]->Data_Service_ID))@foreach($Pull as $pull)@if($pull->Custom_Data_Service_ID==$page[0]->Data_Service_ID) <option value='{{$pull->Custom_Data_Service_ID}}' selected><?php echo $pull->Custom_Service_Name ?></option>@else <option value='{{$pull->Custom_Data_Service_ID}}'><?php echo $pull->Custom_Service_Name ?>@endif @endforeach @else @foreach($Pull as $pull)  <option value='{{$pull->Custom_Data_Service_ID}}'><?php echo $pull->Custom_Service_Name ?></option> @endforeach @endif";
        }
    }

</script>
@endsection