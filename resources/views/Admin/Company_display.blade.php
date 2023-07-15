@extends('layouts.user_type.auth')
@section('content')

<div x-data="{ showMessage: true }" x-init="setTimeout(() => showMessage = false, 3000)" x-show="showMessage" >
    @if(Session::has('success'))
      <p class="border border-3 border-success  rounded m-1 p-1 text-success fw-bold">{{ Session::get('success') }}</p>
    @endif
    @if(Session::has('delete'))
    <p class="border border-3 border-danger  rounded m-1 p-1 text-danger fw-bold">{{ Session::get('delete') }}</p>
    @endif
</div>

<div class="card p-3">
    <div class="d-flex flex-row-reverse">
        <a href="{{ url('Admin-Add-Display') }}" class="btn btn-dark btn-sm p-2 m-1">Add</a>
        <a href="{{ url('Admin-Display-trash')}}" class="btn btn-danger btn-sm p-2 m-1">Recycle Bin</a>
    </div>
    <div class="table-responsive">

        <table class="table table-bordered text-sm text-center">
            <tr>
                <th>Device Name</th>
                <th>Device Type</th>
                <th> Frame Height</th>
                <th>Frame Width</th>
                <th>Frame XPos</th>
                <th>Frame YPos</th>
                <th>Frame Rows</th>
                <th>Frame Cols</th>
                
                {{-- <th>Device Image Path</th> --}}
                <th>Action</th>
        </tr>
        @foreach($input as $select)
        <tr>
            <td>{{ $select->Device_Name}}</td>
            @foreach($edit as $edits)
                @if ($select->Device_Type_ID==$edits->Device_Type_ID)
                <td>{{ $edits->Device_Type_Name}}</td>
                @endif
            @endforeach
            <td>{{ $select->Device_FrameHeight}}</td>
            <td>{{ $select->Device_FrameWidth}}</td>
            <td>{{ $select->Device_Frame_Xpos}}</td>
            <td>{{ $select->Device_Frame_Ypos}}</td>
            <td>{{ $select->Device_Rows}}</td>
            <td>{{ $select->Device_Cols}}</td>
        
            {{-- <td>{{ $select->Device_Frame_Image_Path}}</td> --}}
            <td class="d-flex  justify-content-around">
                <a href="Admin-Edit-Display/{{$select->Device_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0" ><i class="fas fa-edit"></i></a>
                <form method="POST" action="/Admin-Display-Delete/{{$select->Device_ID}}">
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