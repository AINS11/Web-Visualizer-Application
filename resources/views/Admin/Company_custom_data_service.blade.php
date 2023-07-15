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
        <a href="{{ url('Admin-AddCustom-Data') }}" class="btn btn-dark btn-sm p-2 m-1">Add</a>
        <a href="{{ url('Admin-Custom-Service-trash')}}" class="btn btn-danger btn-sm p-2 m-1">Recycle Bin</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered text-sm text-center">
            <tr>
                <th>Last Update</th>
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
             @foreach ($show as $item)
              <tr>
                <td>{{$item->updated_at}}</td>
                <td>{{$item->Custom_Service_Name}}</td>
                <td>
                 @foreach($select as $selects)
                    @if($item->Company_ID==$selects->Company_ID)
                        {{$selects->Company_Name}}
                     @endif 
                @endforeach
                </td>
                <td>
                    @if($item->Service_Data_Pull_Method==0)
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
                    <a href="Admin-Custom-Data-edit/{{$item->Custom_Data_Service_ID}}" class="btn btn-outline-dark pb-1 pt-1" style="margin: 0"><i class="fas fa-edit"></i></a>
                   
                   <form action="Admin-Custom-Data-delete/{{$item->Custom_Data_Service_ID}}" method="post">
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
</div>
@endsection