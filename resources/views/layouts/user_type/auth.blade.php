@extends('layouts.app')

@section('auth')

@php
    use App\Models\app_access_tbl;
    use App\Models\User;  
    use App\Models\Data_Service_Master_tbl;
    use App\Models\Custom_Service_Data_tbl;


    // $input=app_access_tbl::where('User_ID','=',Auth::user()->id)->first();
    if(Auth::user()->User_Role==2){
        $select=app_access_tbl::where('Access_ID','=',Auth::user()->User_Role)->first();
    }
    elseif(Auth::user()->User_Role==1){
        $select=app_access_tbl::where('Access_ID','=',Auth::user()->User_Role)->first();
    }
    else{
        $select=app_access_tbl::where('Access_ID','=',Auth::user()->Access_ID)->first();
    }
    
    $push=Data_Service_Master_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
    $pull=Custom_Service_Data_tbl::where('Company_ID','=',Auth::user()->Company_ID)->get();
    if($select==null){
        die('Pemission is not given!!!!');
    }
@endphp

    @if(\Request::is('static-sign-up'))
        @include('layouts.navbars.guest.nav')
        @yield('content')
        @include('layouts.footers.guest.footer')  
    @elseif (\Request::is('static-sign-in')) 
        @include('layouts.navbars.guest.nav')
            @yield('content') -->
        @include('layouts.footers.guest.footer') 
    
    @else
        @if (\Request::is('rtl'))  
            @include('layouts.navbars.auth.sidebar-rtl')
            <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg overflow-hidden">
                @include('layouts.navbars.auth.nav-rtl')
                <div class="container-fluid py-4">
                    @yield('content')
                    <!-- @include('layouts.footers.auth.footer') -->
                </div>
            </main>

        @elseif (\Request::is('profile'))  
            @include('layouts.navbars.auth.sidebar')
            <div class="main-content position-relative bg-gray-100 max-height-vh-100 h-100">
                @include('layouts.navbars.auth.nav')
                @yield('content')
            </div>

        @elseif (\Request::is('virtual-reality')) 
            @include('layouts.navbars.auth.nav')
            <div class="border-radius-xl mt-3 mx-3 position-relative" style="background-image: url('../assets/img/vr-bg.jpg') ; background-size: cover;">
                @include('layouts.navbars.auth.sidebar')
                <main class="main-content mt-1 border-radius-lg">
                    @yield('content')
                </main>
            </div>
            <!-- @include('layouts.footers.auth.footer') -->
        @else
            @include('layouts.navbars.auth.sidebar', ['select'=>$select,'push'=>$push,'pull'=>$pull])
            <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg {{ (Request::is('rtl') ? 'overflow-hidden' : '') }}">
                @include('layouts.navbars.auth.nav')
                <div class="container-fluid py-4">
                    @yield('content')
                    <!-- @include('layouts.footers.auth.footer') -->
                </div>
            </main>
        @endif

        <!-- @include('components.fixed-plugin') -->
    @endif

    

@endsection