@extends('layouts.user_type.auth')

@section('content')


<div x-data="{ showMessage: true }" x-init="setTimeout(() => showMessage = false, 3000)" x-show="showMessage">
    @if(Session::has('success'))
    <p class="border border-3 border-success  rounded m-1 p-1 text-success fw-bold">{{ Session::get('success') }}</p>
    @endif
    @if(Session::has('delete'))
    <p class="border border-3 border-danger  rounded m-1 p-1 text-danger fw-bold">{{ Session::get('delete') }}</p>
    @endif
</div>
<div class="card p-3">
    <div class="d-flex flex-row-reverse bd-highlight">
        <a href="{{ url('Admin-Company-Add')}}" class="btn btn-dark btn-sm p-2 m-1">Add</a>
        <a href="{{ url('Admin-Company-Trash')}}" class="btn btn-danger btn-sm p-2 m-1">Recycle Bin</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered text-center text-sm">
            <tr>
                <th>User Name</th>
                <th>Email ID</th>
                <th>Role</th>
                <th>Contact No.</th>
                <th>Action</th>
            </tr>
            @foreach ($select as $user)
            <tr>
                <td>{{$user->name}}</td>
                <td>{{$user->email}}</td>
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
                <td class="d-flex justify-content-around">
                    @if($user->User_Removable==0 OR Auth::user()->id==$user->id)
                    <a href="Company-edit/{{$user->name}}" class="btn btn-outline-dark pt-1 pb-1" style="margin: 0"><i
                            class="fas fa-edit"></i></a>
                    @elseif($user->User_Removable==1)
                    <a href="Company-edit/{{$user->name}}" class="btn btn-outline-dark pt-1 pb-1" style="margin: 0"><i
                            class="fas fa-edit"></i></a>
                    <form method="POST" action="/Company-delete/{{$user->id}}">
                        @method ('DELETE')
                        @csrf
                        <button type="submit" class="btn btn-outline-danger pt-1 pb-1" style="margin: 0"
                            onclick="return confirm('Are You Sure !!  You Want To Delete?')"><i
                                class="fa fa-trash"></i></button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </table>
    </div>
    {{ $select->links() }}
</div>

@endsection