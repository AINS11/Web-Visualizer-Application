@extends('layouts.user_type.auth')
@section('content')

{{-- <a href="javascript:history.back()" class="p-1 btn btn-dark w-5"><i class="fa fa-arrow-left p-0"></i></a> --}}
<a href="{{ URL::route('AdminCustom.show') }}" class="p-2 btn btn-dark "><i class="fas fa-arrow-left"></i></a>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered text-sm text-center">
            <tr>
                <th>Company Name</th>
                <th>Custom Service Name</th>
                <th>Service Data Pull Method</th>
                <th>Service_Data_Request_Content</th>
                <th>Cron_Method</th>
                <th>Service Data Header</th>
                <th>Custom API URL</th>
                <th>Deleted At</th>
                <th>Action</th>
            </tr>
            @foreach($input as $select)
            <tr>
                <td>{{$select->Company_ID}}</td>
                <td>{{$select->Custom_Service_Name}}</td>
                <td>{{$select->Service_Data_Pull_Method}}</td>
                <td>{{$select->Service_Data_Request_Content}}</td>
                <td>{{$select->Cron_Method}}</td>
                <td>{{$select->Service_Data_Header}}</td>
                <td>{{$select->Custom_API_URL}}</td>
                <td>{{$select->deleted_at}}</td>
                <td class="d-flex justify-content-around">
                    <a href="Admin-Custom-Service-restore/{{$select->Custom_Data_Service_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0" onclick="return confirm('Are You Sure !!  You Want To Restore?')"><i class="fa fa-refresh"></i></a>
                    <a href="Admin-Custom-deleteforever/{{$select->Custom_Data_Service_ID}}" class="btn btn-outline-danger pt-1 pb-1" style="margin-bottom: 0" onclick="return confirm('Are You Sure !!  You Want To Delete Forever?')"><i class="fa fa-trash"></i></a>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>


@endsection