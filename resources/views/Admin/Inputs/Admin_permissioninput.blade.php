@extends('layouts.user_type.auth')
@section('content')
<style>
    input[type=number]::-webkit-inner-spin-button,
  input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    margin: 0;
  }
</style>
<a href="javascript:history.back()" class="p-2 btn btn-dark"><i class="fa fa-arrow-left p-0"></i></a>
<div class="card p-3">

    <form action="{{ route('AdminPermission.perinput') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-sm">
                <label for="Access_Name">Access Name</label>
                <input type="text" class="form-control form-control-sm" name="Access_Name" required>
            </div>
            <div class="col-sm">
                <label for="inputCompany">Company Name</label>
                <select id="inputCompany" class="form-control form-control-sm" required name="inputCompany">
                    @foreach ($input as $item)
                    <option value="{{$item->Company_ID}}">{{$item->Company_Name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm">
                <label for="Access_Description">Access Description</label>
                <textarea name="Access_Description" id="Access_Description" cols="30" rows="1"
                    class="form-control form-control-sm"></textarea>
            </div>
        </div>
        <div class="table-responsive">


            <table class="table table-bordered text-sm mt-2 ">
                <tr class="text-center">
                    <th>Dashboard</th>
                    <th>User Manage</th>
                    <th>Device Manage</th>
                    <th>Program Manage</th>
                </tr>

                <tr class="text-center">

                    <td>
                        <input type="checkbox" name="Dashboard" class="switch-input" checked id="D">
                    </td>
                    <td>
                        <input type="checkbox" name="User_Manage" class="switch-input" checked id="UM">
                    </td>
                    <td>
                        <input type="checkbox" name="Device_Manage" class="switch-input" checked id="DM">
                    </td>
                    <td>
                        <input type="checkbox" name="Program_Manage" class="switch-input" checked id="PM">
                    </td>
                    <td>
                        <input type="hidden" name="SuperAdmin_Dashboard" class="switch-input" checked id="SA"
                            value='false'>
                    </td>
                </tr>
                <tr class="text-center">
                    <th>Data Service Manage</th>
                    <th>Data Publish Manage</th>
                    <th>Custom Data Manage</th>
                    <th>Access Manage</th>
                </tr>
                <tr class="text-center">
                    <td>
                        <input type="checkbox" name="DataService_Manage" class="switch-input" checked id="DSM">
                    </td>
                    <td>
                        <input type="checkbox" name="DataPublish_Manage" class="switch-input" checked id="DPM">
                    </td>
                    <td>
                        <input type="checkbox" name="Role_manage" class="switch-input" checked id="RM">
                    </td>
                    <td>
                        <input type="checkbox" name="Access_Manage" class="switch-input" checked id="AM">
                    </td>
                </tr>
            </table>
        </div>
<button type="submit" class="btn btn-dark btn-sm">Submit</button>
</form>
</div>

<script>
    $('#AM').on('change', function(){
   this.value = this.checked ? 1 : 0;

}).change();

$('#RM').on('change', function(){
   this.value = this.checked ? 1 : 0;

}).change();

$('#DPM').on('change', function(){
   this.value = this.checked ? 1 : 0;

}).change();

$('#DSM').on('change', function(){
   this.value = this.checked ? 1 : 0;

}).change();

$('#DM').on('change', function(){
   this.value = this.checked ? 1 : 0;

}).change();

$('#PM').on('change', function(){
   this.value = this.checked ? 1 : 0;

}).change();
$('#UM').on('change', function(){
   this.value = this.checked ? 1 : 0;

}).change();

$('#D').on('change', function(){
   this.value = this.checked ? 1 : 0;

}).change();


</script>
@endsection