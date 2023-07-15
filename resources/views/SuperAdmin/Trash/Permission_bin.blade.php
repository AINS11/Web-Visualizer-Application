@extends('layouts.user_type.auth')
@section('content')
<a href="{{ URL::route('persubmit') }}" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>
<div class="card p-3">
    <table class="table table-bordered text-sm mt-1 ">
        <tr class="text-center">
      
            <th>Access Name</th>
            <th>Company Name</th>
            <th>Deleted At</th>
            <th>Access Description</th>
            <th>Action</th>
        </tr>
        @foreach($input as $item)
        <tr class="text-center">
        
            <td>
                @if ($item->Access_Name =="1")
                SuperAdmin
                @elseif($item->Access_Name =="2")
                Admin
                @elseif($item->Access_Name =='3')
                User
                @else
                {{$item->Access_Name}}
                @endif
            </td>
            <td>
                @foreach($company as $comp)
                    @if($comp->Company_ID==$item->Company_ID)
                        {{$comp->Company_Name}}
                    @endif
                @endforeach
            </td>
            <td>{{$item->deleted_at}}</td>
            <td>{{$item->Access_Description}}</td>
            <td class="d-flex justify-content-around">
                <a href="permission-restore/{{$item->Access_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0"><i class="fa fa-refresh"></i></a>
                <a href="permission-deleteforever/{{$item->Access_ID}}" class="btn btn-outline-danger pt-1 pb-1" style="margin-bottom: 0" onclick="return confirm('Are You Sure !!  You Want To Delete?')"><i class="fa fa-trash"></i></a>
              </td>
        </tr>
        @endforeach
    </table>
</div>

@endsection