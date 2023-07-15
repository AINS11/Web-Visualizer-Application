@extends('layouts.user_type.auth')
@section('content')

@if(request()->is('Search-Device'))
    <a href="javascript:history.back()" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>
@endif

<div class="card p-3">
    <div class="d-flex flex-row-reverse">
        <a href="{{ url('Device-Input') }}" class="btn btn-dark btn-sm p-2 m-1">Add</a>
        <a href="{{ url('Device-Trash')}}" class="btn btn-danger btn-sm p-2 m-1">Recycle Bin</a>
        {{-- <form action="{{ URL('Search-Device')}}" method="Post">
            @csrf
            <div class="row">
                <div class="col">
                    <input class="form-control form-control-sm m-1 " type="search" placeholder="Search" name="Search" aria-label="Search">
                </div>
               
                <div class="col">
                    <button class="btn btn-dark btn-sm m-1 p-2" type="submit">Search</button>
                </div> 
                
            </div>
        </form> --}}
    </div>
    <div class="table-responsive">

        <table class="table table-bordered text-sm text-center">
            <tr>
                <th>Device Name</th>
                <th>Company Name</th>
                <th>Device Type</th>
                <th>Frame Height</th>
                <th>Frame Width</th>
                <th>Frame XPos</th>
                <th>Frame YPos</th>
                <th>Frame BG Color</th> 
                {{-- <th>Device Image Path</th> --}}
                <th>Action</th>
        </tr>
        @foreach(@$input as $select)
        <tr>
            <td>{{ $select->Device_Name}}</td>
            <td>
                @foreach($company as $selects)
                @if($select->Company_ID==$selects->Company_ID)
                    {{$selects->Company_Name}}
                @endif 
                @endforeach
            </td>
           
            @foreach($edit as $edits)
                @if ($select->Device_Type_ID==$edits->Device_Type_ID)
                <td>{{ $edits->Device_Type_Name}}</td>
                @endif
            @endforeach
            <td>{{ $select->Device_FrameHeight}}</td>
            <td>{{ $select->Device_FrameWidth}}</td>
            <td>{{ $select->Device_Frame_Xpos}}</td>
            <td>{{ $select->Device_Frame_Ypos}}</td>
            <td>{{ $select->Device_Frame_BGColor}}</td>
            {{-- <td>{{ $select->Device_Frame_Image_Path}}</td> --}}
            <td class="d-flex  justify-content-end">
                <a href="Edit-Device/{{$select->Device_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0" ><i class="fas fa-edit"></i></a>
                <form method="POST" action="/Device-Delete/{{$select->Device_ID}}">
                    @method ('DELETE')
                    @csrf
                    <button type="submit" class="btn btn-outline-danger pt-1 pb-1 " onclick="return confirm('Are You Sure !!  You Want To Delete?')" style="margin-bottom: 0"><i class="fas fa-trash"></i></button>
                  </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
{{ $input->links() }}
</div>
@endsection