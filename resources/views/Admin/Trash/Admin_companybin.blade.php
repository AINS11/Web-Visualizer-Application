@extends('layouts.user_type.auth')
@section('content')

{{-- <a href="{{ url()->previous('../Company-User-Manage') }}" class="p-1 btn btn-dark w-5"><i class="fa fa-arrow-left p-0"></i></a> --}}
{{-- <a href="javascript:history.back('../Company-User-Manage')" class="p-1 btn btn-dark w-5"><i class="fa fa-arrow-left p-0"></i></a> --}}

<a href="{{ URL::route('companysubmit') }}" class="p-2 btn btn-dark "><i class="fas fa-arrow-left"></i></a>

<div class="card p-3">
<div class="table-responsive">
<table class="table table-bordered text-sm mt-1">
    <tr class="text-center">
      <th>Email</th>
      <th>User Name</th>
      <th>Role</th>
      <th>Contact No.</th>
      <th>Deleted At</th>
      <th>Restore</th>
    </tr>
    @foreach ($input as $user)
    <tr class="text-center">
      <td>{{$user->email}}</td>
      <td>{{$user->name}}</td>
      <td>
        @if($user->User_Role==2)
            Admin        
        @else
            User
        @endif
      </td>
      <td>{{$user->phone}}</td>
      <td>{{$user->deleted_at}}</td>
      <td class="d-flex justify-content-around">
        <a href="/Company-restore/{{$user->id}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0" onclick="return confirm('Are You Sure !!  You Want To Restore?')"><i class="fa fa-refresh"></i></a>
        <a href="/Company-Trash/{{$user->id}}" class="btn btn-outline-danger pt-1 pb-1" style="margin-bottom: 0" onclick="return confirm('Are You Sure !!  You Want To Delete?')"><i class="fa fa-trash"></i></a>
      </td>
    </tr>
    @endforeach
  </table>
</div>
</div>

@endsection

