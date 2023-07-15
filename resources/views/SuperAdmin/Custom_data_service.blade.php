@extends('layouts.user_type.auth')
@section('content')

{{-- <a href="javascript:history.back()" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a> --}}

@if(request()->is('Search-Custom'))
    <a href="javascript:history.back()" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>
@endif

@php
  use Illuminate\Support\Str;    
@endphp

<div class="card p-3">
    <div class="d-flex flex-row-reverse">
        <a href="{{url('Add-Custom-Data') }}" class="btn btn-dark btn-sm p-2 m-1">Add</a>
        <a href="{{url('Custom-Service-trash')}}" class="btn btn-danger btn-sm p-2 m-1">Recycle Bin</a>
        {{-- <form action="{{ URL('Search-Custom')}}" method="Post">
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
                <th>Custom Service Name</th>
                <th>Company Name</th>
                <th>Service Data Pull Method</th>
                <th>Service Data</th>
                <th>Service Data Header</th>
                <th>Service Request Content</th>
                <th>Cron Method</th>
                <th>API Url</th>
                <th>Action</th>
            </tr>
            @if(@$show!=null)
             @foreach (@$show as $item)
              <tr>
                <td>{{@$item->Custom_Service_Name}}</td>
                <td>
                 @foreach($select as $selects)
                    @if(@$item->Company_ID==$selects->Company_ID)
                        {{$selects->Company_Name}}
                        @break
                     @endif 
                @endforeach
                </td>
                <td>
                    @if(@$item->Service_Data_Pull_Method==0)
                    Get
                    @else
                    Post
                    @endif
                </td>
                <td>{{ Str::limit($item->Custom_Data,20)}}</td>
                <td>{{Str::limit($item->Service_Data_Header,20)}}</td>
                <td>{{$item->Service_Data_Request_Content}}</td>
                <td>{{$item->Cron_Method}}</td>
                <td>{{$item->Custom_API_URL}}</td>
                <td  class="d-flex  justify-content-around  ">
                    <a href="Custom-Data-edit/{{@$item->Custom_Data_Service_ID}}" class="btn btn-outline-dark pb-1 pt-1" style="margin: 0"><i class="fas fa-edit"></i></a>
                   
                   <form action="Custom-Data-delete/{{$item->Custom_Data_Service_ID}}" method="post">
                    @method('DELETE')
                    @csrf
                       <button class="btn btn-outline-danger pb-1 pt-1" style="margin: 0" onclick="return confirm('Are You Sure !!  You Want To Delete ?')"><i class="fas fa-trash"></i></button>
                   </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
    {{ $show->links() }}
    @endif
</div>
@endsection