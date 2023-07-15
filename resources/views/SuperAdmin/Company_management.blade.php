@extends('layouts.user_type.auth')
@section('content')

    @if (Auth::user()->User_Role == 1)

        @if (request()->is('Search-Company'))
            <a href="javascript:history.back()" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>
        @endif
        <div class="card p-3">
            <div class="d-flex flex-row-reverse bd-highlight">
                <a href="{{ url('Add-Company') }}" class="btn btn-dark btn-sm p-2 m-1">Add Company</a>
                <a href="{{ url('Company-trash') }}" class="btn btn-danger btn-sm p-2 m-1">Recycle Bin</a>
                {{-- <form action="{{ URL('Search-Company')}}" method="Post">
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
                        <th>Company ID</th>
                        <th>Company Name</th>
                        <th>Company Email</th>
                        <th>Company Phone</th>
                        <th>Company Address</th>
                        <th>Account Validity</th>
                        <th>Account Suspend</th>
                        <th>Action</th>
                    </tr>

                    @if (@$input != null)
                        @foreach ($input as $item)
                            <tr class="text-sm">
                                <td>{{ $item->Company_ID }}</td>
                                <td>{{ $item->Company_Name }}</td>
                                <td>{{ $item->Company_Email }}</td>
                                <td>{{ $item->Company_Contact_No }}</td>
                                <td>{{ $item->Company_Address }}</td>
                                <td>
                                    @if ($item->Company_Account_Suspend != 1)
                                        --
                                    @else
                                        @php                             
                                            $check = explode(' ', $item->Company_Account_Validity);
                                        @endphp
                                        @if($check[0]=="2050-12-31")
                                            Life Time
                                        @else
                                        {{ $item->Company_Account_Validity }}
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    @if ($item->Company_Account_Suspend == 1 and $item->Company_Account_Validity != null)
                                        Ongoing
                                    @else
                                        Suspended
                                    @endif
                                </td>
                                <td class="d-flex justify-content-between">
                                    <a href="Company/{{ $item->Company_ID }}" class="btn btn-outline-dark pt-1 pb-1"
                                        style="margin-bottom: 0"><i class="fas fa-edit"></i></a>
                                    <form method="POST" action="/Companydelete/{{ $item->Company_ID }}">
                                        @method ('DELETE')
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger pt-1 pb-1 "
                                            onclick="return confirm('Are You Sure !!  You Want To Delete?')"
                                            style="margin-bottom: 0"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                </table>
            </div>
            {{ $input->links() }}
    @endif
    </div>



    @endif
@endsection
