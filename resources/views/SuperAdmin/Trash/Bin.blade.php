@extends('layouts.user_type.auth')
@section('content')
<a href="{{ URL::route('usersubmit') }}" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>
<div class="card p-3">
  <table class="table table-bordered text-sm mt-1">
    <tr class="text-center">
      <th>Company Name</th>
      <th>Email</th>
      <th>User Name</th>
      <th>Role</th>
      <th>Contact No.</th>
      <th>Deleted At</th>
      <th>Restore</th>
    </tr>
    @foreach ($input as $user)
    <tr class="text-center">
      <td>
        @foreach($company as $com)
        @if($com->Company_ID==$user->Company_ID)
        {{$com->Company_Name}}
        @endif
        @endforeach
      </td>
      <td>{{$user->email}}</td>
      <td>{{$user->name}}</td>
      <td>
        @if ($user->User_Role==1)
        SuperAdmin
        @elseif($user->User_Role==2)
        Admin
        @else
        User
        @endif
      </td>
      <td>{{$user->phone}}</td>
      <td>{{$user->deleted_at}}</td>
      <td class="d-flex justify-content-around">
        <a href="restore/{{$user->id}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0"><i
            class="fa fa-refresh"></i></a>
        <a href="/trash/delete/{{$user->id}}" class="btn btn-outline-danger pt-1 pb-1" style="margin-bottom: 0"
          onclick="return confirm('Are You Sure !!  You Want To Delete?')"><i class="fa fa-trash"></i></a>
      </td>
    </tr>
    @endforeach
  </table>
</div>
@endsection