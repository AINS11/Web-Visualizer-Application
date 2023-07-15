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

@php
 
 use Illuminate\Support\Str; 

@endphp


<div class="card p-3">
    <div class="d-flex flex-row-reverse">
        <a href="{{url('Admin-Add-Data')}}" class="btn btn-dark btn-sm p-2 m-1">Add</a>
        <a href="{{url('Admin-Data-Service-trash')}}" class="btn btn-danger btn-sm p-2 m-1">Recycle Bin</a>
    </div>
    <div class="table-responsive">
    <table class="table table-bordered text-sm text-center">
        <tr>
            <th>Service ID</th>
            <th>Last Update</th>
            <th>Service Name</th>
            <th>Company Name</th>
            <th>Service Data</th>
            <th>Service Input Type</th>
            <th>Action</th>
        </tr>
        @foreach($input as $check)
        <tr>
            <td>
            @if($check->Service_Data==null)
             <i  class="fa fa-exclamation text-warning">  .</i>
                {{$check->Service_ID}}
            @else
            {{$check->Service_ID}}
            @endif
            </td>
            <td>{{$check->updated_at}}</td>
            <td>{{ $check->Service_Name}}</td>
            <td>
                @foreach($select as $selects)
                @if($check->Company_ID==$selects->Company_ID)
                    {{$selects->Company_Name}}
                 @endif 
             @endforeach
            </td>
            <td>{{ Str::limit($check->Service_Data,20)}}</td>
            <td>
                @foreach($data as $selects)
                @if($check->Service_Input_Type==$selects->Service_Type_ID)
                    {{$selects->Service_Type_Name}}
                 @endif 
             @endforeach
            </td>
            <td class="d-flex  justify-content-around">
                <a href="Admin-Data-service-edit/{{$check->Service_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0" ><i class="fas fa-edit"></i></a>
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