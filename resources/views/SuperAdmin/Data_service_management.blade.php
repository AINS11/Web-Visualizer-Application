@extends('layouts.user_type.auth')
@section('content')

@php
 
 use Illuminate\Support\Str; 

@endphp
@if(request()->is('Search-Data'))
    <a href="javascript:history.back()" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>
@endif

<div class="card p-3">
    <div class="d-flex flex-row-reverse">
        <a href="{{url('Add-Data')}}" class="btn btn-dark btn-sm p-2 m-1">Add</a>
        <a href="{{url('Data-Service-trash')}}" class="btn btn-danger btn-sm p-2 m-1">Recycle Bin</a>
        {{-- <form action="{{ URL('Search-Data')}}" method="Post">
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
            <th>Service Name</th>
            <th>Company Name</th>
            <th>Service Data</th>
            <th>Service Input Type</th>
            <th>Action</th>
        </tr>
        @foreach($input as $check)
        <tr>
            <td>{{ $check->Service_Name}}</td>
            <td>
                @foreach($select as $selects)
                @if($check->Company_ID==$selects->Company_ID)
                    {{$selects->Company_Name}}
                 @endif 
             @endforeach
            </td>
            <td>{{Str::limit($check->Service_Data,20)}}</td>
            <td>
                @foreach($data as $selects)
                @if($check->Service_Input_Type==$selects->Service_Type_ID)
                    {{$selects->Service_Type_Name}}
                 @endif 
             @endforeach
            </td>
            <td class="d-flex  justify-content-around">
                <a href="Data-service-edit/{{$check->Service_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0" ><i class="fas fa-edit"></i></a>
                <form action="Data-service-delete/{{$check->Service_ID}}" method="POST">
                    @method('DELETE')
                    @csrf
                    <button class="btn btn-outline-danger pt-1 pb-1" style="margin-bottom: 0" onclick="return confirm('Are You Sure !!  You Want To Delete?')"><i class="fas fa-trash"></i></button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    </div>
    {{ $input->links() }}
</div>
@endsection