@extends('layouts.user_type.auth')
@section('content')

@if(request()->is('Search-Publish'))
    <a href="javascript:history.back()" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>
@endif

<div class="card p-3">
    <div class="d-flex flex-row-reverse">
        <a href="{{url('Add-Display')}}" class="btn btn-dark btn-sm p-2 m-1">Add</a>
        <a href="{{url('Display-Publish-trash')}}" class="btn btn-danger btn-sm p-2 m-1">Recycle Bin</a>
        {{-- <form action="{{ URL('Search-Publish')}}" method="Post">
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
    <table class="table table-bordered text-center text-sm">
        <tr>
            <th>Company Name</th> 
            <th>Device Name</th>
            <th>Publish URL</th>
            <th>Program Name</th>
            <th>Action</th>
        </tr>
        @foreach($input as $select)
        <tr>
            <td>
                @foreach($company as $check)
                     @if($select->Company_ID==$check->Company_ID)
                     {{$check->Company_Name}}
                     @endif
                @endforeach
            </td>
            <td>
                @foreach($device as $check)
                 @if($select->Device_ID==$check->Device_ID)
                    {{$check->Device_Name}}
                 @endif
            @endforeach
            </td>
            <td>
                {{request()->root()}}/Frame-info/{{$select->Publish_ID}}
            </td>
            <td>
                @foreach($program as $check)
                 @if($select->Program_ID==$check->Program_ID)
                    {{$check->Program_Name}}
                 @endif
             @endforeach
            </td>
            <td  class="d-flex  justify-content-around  ">
                <a href="Edit-Display/{{$select->Publish_ID}}" class="btn btn-outline-dark pb-1 pt-1" style="margin: 0"><i class="fas fa-edit"></i></a>
               
               <form action="Delete-Display/{{$select->Publish_ID}}" method="post">
                @method('DELETE')
                @csrf
                   <button class="btn btn-outline-danger pb-1 pt-1" style="margin: 0" onclick="return confirm('Are You Sure !!  You Want To Delete?')"><i class="fas fa-trash"></i></button>
               </form>
            </td>
        </tr>
        @endforeach
    </table>
    </div>
    {{ $input->links() }}
</div>
@endsection