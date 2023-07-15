@extends('layouts.user_type.auth')
@section('content')

@if(request()->is('Search'))
    <a href="javascript:history.back()" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>
@endif

<div class="card p-3">

    <div class="d-flex flex-row-reverse bd-highlight mt-0 pt-0  ">

        <a href="{{ url('Add-Permission')}}" class="btn btn-dark btn-sm p-2 m-1"> Add</a>

        <a href="{{ url('Permission-trash')}}" class="btn btn-danger btn-sm p-2 m-1 "> Recycle Bin</a>

        {{-- <form action="{{ URL('Search')}}" method="Post">
            @csrf
            <div class="row">
                <div class="col-sm">
                    <input class="form-control form-control-sm m-1 " type="search" placeholder="Search" name="Search" aria-label="Search">
                </div>
               
                <div class="col-sm">
                    <button class="btn btn-dark btn-sm m-1 p-2" type="submit">Search</button>
                </div> 
                
            </div>
        </form> --}}
    </div>
    <div class="table-responsive">


        <table class="table table-bordered text-sm mt-1 ">
            <tr class="text-center">
                <th>Company Name</th>
                <th>Access Name</th>
                <th>Access Description</th>
                <th>Action</th>
            </tr>
            @if(@$input!=null)
            @foreach(@$input as $item)
            <tr class="text-center">
                <td data-toggle="tab">
                    @foreach(@$company as $check)
                    @if($item->Company_ID==@$check->Company_ID)
                    {{@$check->Company_Name}}
                    @break
                    @endif
                    @endforeach
                </td>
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
                
                <td>{{$item->Access_Description}}</td>
                <td class="d-flex justify-content-around ">
                    @if($item->Access_ID==1 )
                    {{-- <a href="permission-edit/{{$item->Access_ID}}" class="btn btn-outline-dark pb-1 pt-1"
                        style="padding: 1px 20px 1px 20px; margin-bottom:0%"><i class="fas fa-edit"></i></a> --}}
                    {{-- <a href="permission-delete/{{$item->Access_ID}}"
                        onclick="return confirm('Are You Sure     !!  You Want To Delete?')"
                        class="btn btn-outline-danger pt-1" style="padding: 1px 20px 1px 20px; margin-bottom:0%"><i
                            class="fas fa-trash"></i></a> --}}
                    @elseif($item->Access_ID==2 or $item->Access_ID==3)
                    {{-- <a href="permission-edit/{{$item->Access_ID}}" class="btn btn-outline-dark pb-1 pt-1"
                        style="padding: 1px 20px 1px 20px; margin-bottom:0%"><i class="fas fa-edit"></i></a>
                    <form action="/permission-delete/{{$item->Access_ID}}" method="POST">
                        @method('DELETE')
                        @csrf
                        <button class="btn btn-outline-danger pt-1 pb-1" style="margin-bottom: 0"
                            onclick="return confirm('Are You Sure !!  You Want To Delete?')"><i
                                class="fas fa-trash"></i></button>
                    </form> --}}
                    @else
                    <a href="permission-edit/{{$item->Access_ID}}" class="btn btn-outline-dark pb-1 pt-1"
                        style="padding: 1px 20px 1px 20px; margin-bottom:0%"><i class="fas fa-edit"></i></a>

                    <form action="/permission-delete/{{$item->Access_ID}}" method="POST">
                        @method('DELETE')
                        @csrf
                        <button class="btn btn-outline-danger pt-1 pb-1" style="margin-bottom: 0"
                            onclick="return confirm('Are You Sure !!  You Want To Delete?')"><i
                                class="fas fa-trash"></i></button>
                    </form>

                    @endif
                </td>
            </tr>
            @endforeach
        </table>
    </div>
    {{ $input->links() }}
    @endif
</div>

@endsection