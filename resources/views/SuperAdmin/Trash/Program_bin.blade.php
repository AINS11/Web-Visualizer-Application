@extends('layouts.user_type.auth')
@section('content')

<a href="{{ URL::route('Program.show') }}" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered text-center text-sm">
            <tr>
                <th>Program Name</th>
                <th>Company Name</th>
                <th>State</th>
                <th>Deleted At</th>
                <th>Action</th>
            </tr>
            @foreach($input as $select)
            <tr>
                <td>{{$select->Program_Name}}</td>
                <td>     
                    @foreach($company as $see)
                    @if($see->Company_ID==$select->Company_ID)
                    {{ $see->Company_Name}}
                    @endif
                    @endforeach</td>
                <td> @if ($select->State==0)
                    False
                    @else
                    True
                    @endif
                </td>
                <td>{{$select->deleted_at}}</td>

                <td class="d-flex justify-content-around">
                    <a href="Program-restore/{{$select->Program_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0" onclick="return confirm('Are You Sure !!  You Want To Restore?')"><i class="fa fa-refresh"></i></a>
                    <a href="Program-deleteforever/{{$select->Program_ID}}"  class="btn btn-outline-danger pt-1 pb-1" style="margin-bottom: 0" onclick="return confirm('Are You Sure !!  You Want To Delete Forever?')"><i class="fa fa-trash"></i></a>
                  </td>

            </tr>
            @endforeach
        </table>
    </div>
</div>

@endsection