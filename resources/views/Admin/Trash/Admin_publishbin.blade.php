@extends('layouts.user_type.auth')
@section('content')
{{-- <a href="javascript:history.back()" class="p-1 btn btn-dark w-5"><i class="fa fa-arrow-left p-0"></i></a> --}}

<a href="{{ URL::route('AdminPublish.show') }}" class="p-2 btn btn-dark "><i class="fas fa-arrow-left"></i></a>

<div class="card p-3">
    <table class="table table-bordered text-sm text-center">
        <tr>
            <th>Company Name</th>
            <th>Program Name</th>
            <th>Device Name</th>
            <th>Action</th>
            <th>Deleted At</th>
        </tr>
        @foreach($input as $show)
        <tr>
            <td>
                @foreach($company as $select)
                @if($select->Company_ID==$show->Company_ID)
                {{$select->Company_Name}}
                @endif
                @endforeach
            </td>
            <td>
                @foreach($program as $select)
                @if($select->Program_ID==$show->Program_ID)
                {{$select->Program_Name}}
                @endif
                @endforeach
            </td>
            <td>
                @foreach($device as $select)
                @if($select->Device_ID==$show->Device_ID)
                {{$select->Device_Name}}
                @endif
                @endforeach
            </td>
            <td>{{$show->deleted_at}}</td>
            <td class="d-flex justify-content-around">
                <a href="Display-restore/{{$show->Publish_ID}}" class="btn btn-outline-dark pt-1 pb-1"
                    style="margin-bottom: 0" onclick="return confirm('Are You Sure !!  You Want To Restore?')"><i
                        class="fa fa-refresh"></i></a>
                <a href="Display-deleteforever/{{$show->Publish_ID}}" class="btn btn-outline-danger pt-1 pb-1"
                    style="margin-bottom: 0" onclick="return confirm('Are You Sure !!  You Want To Delete Forever?')"><i
                        class="fa fa-trash"></i></a>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection