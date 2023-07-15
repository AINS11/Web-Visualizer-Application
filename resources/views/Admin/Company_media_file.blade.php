@extends('layouts.user_type.auth')

@section('content')

@php
use App\Models\company_master_tbl;
use Carbon\Carbon;

$Acc=company_master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->first();
$accdate=Carbon::parse($Acc->Company_Account_Validity);
$current=Carbon::now();

$check=true;

if($current->gt($accdate) OR $Acc->Company_Account_Suspend==0 ){

    $check=false;

}

@endphp

@if($check==true)
<div class="card p-2">  
<iframe src="{{ url('laravel-filemanager') }}" style="width:100%;" frameborder="0" height=520" width="1050"></iframe>
</div>
@else
<div class="card p-3">
    <div class="border border-danger rounded">
        <div class="p-2 m-2 text-danger text-bold">Account Has Been Suspended</div>
    </div>
</div>
@endif

@endsection