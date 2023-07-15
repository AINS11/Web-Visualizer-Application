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
        <a href="{{ url('Admin-Add-Program') }}" class="btn btn-dark btn-sm p-2 m-1">Add</a>
        <a href="{{ url('Admin-Program-Bin') }}" class="btn btn-danger btn-sm p-2 m-1">Recycle Bin</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered text-sm text-center">
            <tr>
                <th>Program Name</th>
                <th>Company Name</th>
                <th>State</th>
                <th>Action</th>
            </tr>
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
                    @if($input->State==0)
                    Enabled
                    @else
                    Disabled
                    @endif
                </td>
                <td class="d-flex  justify-content-around">
                    <a href="Admin-Edit-Program/{{$input->Program_ID}}" class="btn btn-outline-dark pt-1 pb-1"
                        style="margin-bottom: 0"><i class="fas fa-edit"></i></a>


                @if($input->State==0)
                
                    @if($see==null)
        
                    <a href="Configure-Program/{{$input->Program_ID}}" class="btn btn-outline-dark pt-1 pb-1"
                    style="margin-bottom: 0"><i class="fa fa-gear"></i></a> 
                    
                    @else    
                    @foreach($see as $check)
                    @if($input->Program_ID==$check)
                   
                    <div>
                        {{-- <i class="fa fa-exclamation text-warning"></i> --}}
                        <a href="Configure-Program/{{$input->Program_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0"><i class="fa fa-gear"></i></a>  
                    </div>
                    @php
                    array_shift($see);
                   @endphp
                    @break
                   @else
                   <a href="Configure-Program/{{$input->Program_ID}}" class="btn btn-outline-dark pt-1 pb-1" style="margin-bottom: 0"><i class="fa fa-gear"></i></a>   
                   
                   @break
                   @endif
                    @endforeach
                    @endif
                   
                        <form method="POST" action="Admin-Delete-Program/{{$input->Program_ID}}">
                        @method ('DELETE')
                        @csrf
                        <button type="submit" class="btn btn-outline-danger pt-1 pb-1 "
                            onclick="return confirm('Are You Sure !!  You Want To Delete?')" style="margin-bottom: 0"><i
                                class="fas fa-trash"></i></button>
                    </form>
                @else

                    <a href="Configure-Program/{{$input->Program_ID}}" class="btn btn-outline-dark pt-1 pb-1 disabled"
                        style="margin-bottom: 0"><i class="fa fa-gear"></i></a>
                    <form method="POST" action="Admin-Delete-Program/{{$input->Program_ID}}">
                        @method ('DELETE')
                        @csrf
                        <button type="submit" class="btn btn-outline-danger pt-1 pb-1 disabled"
                            onclick="return confirm('Are You Sure !!  You Want To Delete?')" style="margin-bottom: 0"><i
                                class="fas fa-trash"></i></button>
                    </form>
                @endif
                </td>
            </tr>
        @endforeach
        </table>
    </div>
    {{  $show->links() }}
</div>
@endsection