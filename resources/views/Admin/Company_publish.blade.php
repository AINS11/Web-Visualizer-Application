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
    <div class="d-flex flex-row-reverse">
        <a href="{{ url('Admin-Add-Publish') }}" class="btn btn-dark btn-sm p-2 m-1">Add</a>
        <a href="{{ url('Admin-Publish-Bin') }}" class="btn btn-danger btn-sm p-2 m-1">Recycle Bin</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered text-center text-sm">
            <tr>
                <th>Company Name</th>
                <th>Device Name</th>
                <th>Publish URL</th>
                <th>Program Name</th>
                <th>Action</th>
            </tr>
            @foreach($input as $select)
            <tr>
                <td>
                    @foreach($company as $check)
                    @if($select->Company_ID==$check->Company_ID)
                    {{$check->Company_Name}}
                    @endif
                    @endforeach
                </td>
                <td>
                    @foreach($device as $check)
                    @if($select->Device_ID==$check->Device_ID)
                    {{$check->Device_Name}}
                    @endif
                    @endforeach
                </td>

                <td> 
                    {{request()->root()}}/Frame-info/{{$select->Publish_ID}}
                </td>

                <td>
                    @foreach($program as $check)
                    @if($select->Program_ID==$check->Program_ID)
                    {{$check->Program_Name}}
                    @endif
                    @endforeach
                </td>
                <td class="d-flex  justify-content-around">
                    <a href="Edit-Display/{{$select->Publish_ID}}" class="btn btn-outline-dark pb-1 pt-1"
                        style="margin: 0"><i class="fas fa-edit"></i></a>

                    <form action="Delete-Display/{{$select->Publish_ID}}" method="post">
                        @method('DELETE')
                        @csrf
                        <button class="btn btn-outline-danger pb-1 pt-1" style="margin: 0"
                            onclick="return confirm('Are You Sure !!  You Want To Delete?')"><i
                                class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
    {{ $input->links() }}
</div>
@endsection