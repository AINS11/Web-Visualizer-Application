@extends('layouts.user_type.auth')
@section('content')


<a href="{{ URL::route('AdminPermission.persubmit') }}" class="p-2 btn btn-dark "><i class="fas fa-arrow-left"></i></a>

<div class="card p-3">
    <table class="table table-bordered text-center text-sm">
        <tr>
            <th>Access Name</th>
            <th>Access Description</th>
            <th>Deleted At</th>
            <th>Action</th>
        </tr>
        @foreach($input as $item )
        <tr>
            <td>{{$item->Access_Name}}</td>
            <td>{{$item->Access_Description}}</td>
            <td>{{$item->deleted_at}}</td>
            <td class="d-flex justify-content-around">
                    <a href="Admin-permission-restore/{{$item->Access_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0" onclick="return confirm('Are You Sure !!  You Want To Restore?')"><i class="fa fa-refresh"></i></a>
                    <a href="Admin-permission-deleteforever/{{$item->Access_ID}}" class="btn btn-outline-danger pt-1 pb-1" style="margin-bottom: 0" onclick="return confirm('Are You Sure !!  You Want To Delete?')"><i class="fa fa-trash"></i></a>
            </td>
        </tr>
        @endforeach
    </table>
</div>

@endsection