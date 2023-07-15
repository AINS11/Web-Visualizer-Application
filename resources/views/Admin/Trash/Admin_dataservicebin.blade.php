@extends('layouts.user_type.auth')
@section('content')

@php
 
 use Illuminate\Support\Str; 

@endphp

{{-- <a href="javascript:history.back()" class="p-1 btn btn-dark w-5"><i class="fa fa-arrow-left p-0"></i></a> --}}
<a href="{{ URL::route('AdminData.show') }}" class="p-2 btn btn-dark "><i class="fas fa-arrow-left"></i></a>
<div class="card p-3">


<div class="table-responsive">
<table class="table table-bordered text-sm mt-1">
    <tr class="text-center">
      <th>Service Name</th>
      <th>Service_Input_Type</th>
      <th>Service_Data</th>
      <th>Company Name</th>
      <th>Deleted At</th>
      <th>Action</th>
    </tr>
    @foreach ($input as $user)
    <tr class="text-center">
      <td>{{$user->Service_Name}}</td>
      <td>
        @foreach($data as $datas)
            @if($user->Service_Input_Type==$datas->Service_Type_ID)
                 {{$datas->Service_Type_Name}}
             @endif
        @endforeach
    </td>
    <td>{{ Str::limit($user->Service_Data,20)}}</td>
      <td>
        @foreach($select as $selects)
            @if($user->Company_ID==$selects->Company_ID)
        {{$selects->Company_Name}}
        @endif
        @endforeach
    </td>
      <td>{{$user->deleted_at}}</td>
      <td class="d-flex justify-content-around">
        <a href="Admin-Data-Service-restore/{{$user->Service_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0" onclick="return confirm('Are You Sure !!  You Want To Restore?')"><i class="fa fa-refresh"></i></a>
        <a href="Admin-Data-deleteforever/{{$user->Service_ID}}"class="btn btn-outline-danger pt-1 pb-1" style="margin-bottom: 0" onclick="return confirm('Are You Sure !!  You Want To Delete Forever?')"><i class="fa fa-trash"></i></a>
      </td>
    </tr>
    @endforeach
</table>
</div>
</div>
@endsection