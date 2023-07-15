@extends('layouts.user_type.auth')
@section('content')
{{-- <a href="javascript:history.back()" class="p-1 btn btn-dark w-5"><i class="fa fa-arrow-left p-0"></i></a> --}}
<div x-data="{ showMessage: true }" x-init="setTimeout(() => showMessage = false, 3000)" x-show="showMessage" >
    @if(Session::has('success'))
      <p class="border border-3 border-success  rounded m-1 p-1 text-success fw-bold">{{ Session::get('success') }}</p>
    @endif
    @if(Session::has('delete'))
    <p class="border border-3 border-danger  rounded m-1 p-1 text-danger fw-bold">{{ Session::get('delete') }}</p>
    @endif
</div>

<div class="card p-3">

        
      
    <div class="d-flex flex-row-reverse bd-highlight">
        <a href="{{ url('Admin-Permission-Add')}}" class="btn btn-dark btn-sm p-2 m-1 "> Add</a>
        <a href="{{ url('Admin-Permission-Bin')}}" class="btn btn-danger btn-sm p-2 m-1 "> Recycle Bin</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered text-sm p-0">
            <tr class="text-center">
                <th>Access Name</th>
                <th>Access Description</th>
                <th>Action</th>
            </tr>
            @foreach($input as $item)
            <tr class="text-center">
                <td>
                    {{$item->Access_Name}}
                </td>
                <td>{{$item->Access_Description}}</td>

                <td class="d-flex justify-content-around">
                    @if(Auth::user()->id==$item->User_ID)
                    <a href="Admin-permission-edit/{{$item->Access_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin: 0"><i class="fa fa-edit"></i></a>

                    @else
                    <a href="Admin-permission-edit/{{$item->Access_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin: 0"><i class="fa fa-edit"></i></a>
                    <form action="Admin-permission-delete/{{$item->Access_ID}}" method="POST">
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
        {{-- <?php $page->links() ?> --}}
    </div>
</div>

@endsection