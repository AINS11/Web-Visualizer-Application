@extends('layouts.user_type.auth')
@section('content')
<a href="{{ URL::route('CompanyDisplay') }}" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>
<div class="card p-3">
<table class="table table-bordered text-sm mt-1">
    <tr class="text-center">
      <th>Company ID</th>
      <th>Company Name</th>
      <th>Company Email</th>
      <th>Company Phone</th>
      <th>Deleted At</th>
      <th>Restore</th>
    </tr>
    @foreach ($input as $user)
    <tr class="text-center">
      <td>{{$user->Company_ID}}</td>
      <td>{{$user->Company_Name}}</td>
      <td>{{$user->Company_Email}}</td>
      <td> {{$user->Company_Contact_No}}</td>
      <td>{{$user->deleted_at}}</td>
      <td class="d-flex justify-content-around">
        <a href="Companyrestore/{{$user->Company_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0"><i class="fa fa-refresh"></i></a>
        <a href="Company/delete/{{$user->Company_ID}}"class="btn btn-outline-danger pt-1 pb-1" style="margin-bottom: 0" onclick="return confirm('Are You Sure !!  You Want To Delete?')"><i class="fa fa-trash"></i></a>
      </td>
    </tr>
    @endforeach
</table>
</div>

@endsection