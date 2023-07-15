@extends('layouts.user_type.auth')
@section('content')

@if(request()->is('Search-Program'))
    <a href="javascript:history.back()" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>
@endif

<div class="card p-3">
    <div class="d-flex flex-row-reverse">
        <a href="{{url('Add-Program')}}" class="btn btn-dark btn-sm p-2 m-1">Add</a>
        <a href="{{url('Program-trash')}}" class="btn btn-danger btn-sm p-2 m-1">Recycle Bin</a>
        {{-- <form action="{{ URL('Search-Program')}}" method="Post">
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
        <table class="table table-bordered text-sm text-center">
            <tr>
                <th>Program Name</th>
                <th>Company Name</th>
                <th>State</th>
                <th>Action</th>
            </tr>
            @if($show!=null)
            @foreach($show as $input)
            <tr>
                <td>{{ $input->Program_Name}}</td>
                <td>
                    @foreach($company as $select)
                    @if($select->Company_ID==$input->Company_ID)
                    {{ $select->Company_Name}}
                    @endif
                    @endforeach
                </td>
                <td>
                    @if ($input->State==0)
                    Enabled
                    @else
                    Disabled
                    @endif
                </td>
                <td class="d-flex  justify-content-around">
                    <a href="Edit-Program/{{$input->Program_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0"><i
                            class="fas fa-edit"></i></a>
                    <form method="POST" action="Delete-Program/{{$input->Program_ID}}">
                        @method ('DELETE')
                        @csrf
                        <button type="submit" class="btn btn-outline-danger pt-1 pb-1 "
                            onclick="return confirm('Are You Sure !!  You Want To Delete?')" style="margin-bottom: 0"><i
                                class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
        {{ $show->links()}}
        @endif
    </div>
</div>
@endsection