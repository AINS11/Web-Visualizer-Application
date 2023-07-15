@extends('layouts.user_type.auth')
@section('content')

<style>
  a.disabled {
    pointer-events: none;
    cursor: default;
    color: rgb(180, 176, 176);
  }

</style>
@if(request()->is('Search-User'))
    <a href="javascript:history.back()" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>
@endif
<div class="card p-3">

 
  <div class="d-flex flex-row-reverse bd-highlight">
    
    <a href="{{ url('Add-User')}}" class="btn btn-dark btn-sm p-2 m-1">Add</a>

    <a href="{{  url('trash') }}" class="btn btn-danger btn-sm p-2 m-1">Recycle Bin</a>

    {{-- <form action="{{ URL('Search-User')}}" method="Post">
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
  <table class="table table-bordered text-sm mt-1 ">
    <tr class="text-center">
      <th>Company Name</th>
      <th>Email ID</th>
      <th>User Name</th>
      <th>Role</th>
      <th>Contact No.</th>
      <th>Action</th>
    </tr>
    @if(@$input!=null)
    @foreach ($input as $user)
    <tr class="text-center">
      @foreach($company as $companys)
        @if($companys->Company_ID ==$user->Company_ID)
        <td>{{$companys->Company_Name}}</td>
        @break
      @endif
      @endforeach
      <td>{{$user->email}}</td>
      <td>{{$user->name}}</td>
      <td>
        @if($user->User_Role==2)
            Admin
        @else
          @foreach($access as $item)
            @if($user->Access_ID==$item->Access_ID)
            {{$item->Access_Name}}
            @endif
          @endforeach
        @endif
      </td>

      <td>{{$user->phone}}</td>
      @if($user->User_Role==2)
      <td class="d-flex justify-content-around">
        <a href="edit/{{$user->id}}"  class=" btn btn-outline-dark pt-1 pb-1" style="padding: 1px 20px 1px 20px; margin-bottom:0"><i class="fas fa-edit"></i></a>
      </td>
      @else
      <td class="d-flex justify-content-around">
        @if($user->User_Removable==0)
        <a href="edit/{{$user->id}}" class=" btn btn-outline-dark pt-1 pb-1" style="padding: 1px 20px 1px 20px; margin-bottom:0"><i class="fas fa-edit"></i></a>
        @else
        <a href="edit/{{$user->id}}" class=" btn btn-outline-dark pt-1 pb-1" style="padding: 1px 20px 1px 20px; margin-bottom:0"><i class="fas fa-edit"></i></a>
        <form method="POST" action="/delete/{{$user->id}}">
          @method ('DELETE')
          @csrf
          <button type="submit" class="btn btn-outline-danger pt-1 pb-1 " onclick="return confirm('Are You Sure !!  You Want To Delete?')"  style="padding: 1px 20px 1px 20px; margin-bottom:0"><i class="fas fa-trash"></i></button>
        </form>
          @endif
        </td>
      @endif
    </tr>
    @endforeach
    
  </table>
  </div>
  {{ $input->links() }}
  @endif
</div>

@endsection