@extends('layouts.user_type.auth')
@section('content')

{{-- <a href="javascript:history.back()" class="p-1 btn btn-dark w-5"><i class="fa fa-arrow-left p-0"></i></a> --}}
<a href="{{ URL::route('AdminDisplay.Put') }}" class="p-2 btn btn-dark "><i class="fas fa-arrow-left"></i></a>
<div class="card p-3">

    <table class="table table-bordered text-sm text-center border-light">
        <tr>
            <th>Device Name</th>
            <th>Device Type</th>
            <th> Frame Height</th>
            <th>Frame Width</th>
            <th>Deleted At</th>
            <th>Action</th>
        </tr>
        @foreach($input as $select)
        <tr>
            <td>{{ $select->Device_Name}}</td>
            <td>{{ $select->Device_Type_ID}}</td>
            <td>{{ $select->Device_FrameHeight}}</td>
            <td>{{$select->Device_FrameWidth}}</td>
            <td>{{$select->deleted_at}}</td>
            <td>
                <a href="Device-Restore/{{$select->Device_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0"class="m-1"><i class="fa fa-refresh"></i></a>
                <a href="Device-DeleteForever/{{$select->Device_ID}}" class="btn btn-outline-danger pt-1 pb-1" style="margin-bottom: 0" class="m-1"><i class="fa fa-trash"></i></a>
            </td>
        </tr>
        @endforeach
    </div>
@endsection