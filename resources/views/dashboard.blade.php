@extends('layouts.user_type.auth')

@section('content')


<style>
  .greendot {
    height: 25px;
    width: 25px;
    background-color: rgb(2, 252, 15);
    border-radius: 50%;
    display: inline-block;
  }

  .reddot {
    height: 25px;
    width: 25px;
    background-color: rgb(243, 6, 6);
    border-radius: 50%;
    display: inline-block;
  }
</style>



<p class=" text-dark"> This is <strong>{{ Auth::user()->name }} </strong>'s Dashboard</p>
<hr class="mt-0 w-20">

<div class="row">
  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
      <div class="card-body p-3">
        <div class="row">
          <div class="col-8 d-flex justify-content-around">
            Publish
            :<strong>{{$count}}</strong>
          </div>
          <div class="col-4 text-end">
            <i class="fa fa-image" style="font-size: 22px;"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col d-flex flex-row-reverse">
    <div class="row">
      <div class="col d-flex justify-content-around">
        {{-- <button class="btn btn-dark btn-sm" onclick="Check()">Refresh</button> --}}
      </div>
      <div class="col-4 text-end">
        {{-- <i class="fa fa-pen" style="font-size: 20px;"></i> --}}
      </div>
    </div>
  </div>
</div>




@for ($i = 0; $i < $count; $i++) <div class="row mt-4">
  <div class="col-lg-5 mb-lg-0 mb-4">
    <div class="card z-index-1" >
      <div class="card-body p-2">
        <div class="row">
          <div class="col">
            <h5 class="ms-2 mt-0 mb-2">{{$comp[$i]}} </h5>
          </div>
          @foreach($see as $lives)
          @if($publish[$i]->Device_ID==$lives->Device_ID AND $lives->Device_Status==0)
          {{-- @php dump($publish[$i]->Device_ID, $lives->Device_ID) @endphp --}}

          <div class="col d-flex justify-content-end pr-1 m-0">
              <div class=" border border-3 rounded border-success text-success p-1">
                <p class="fw-bold mb-0">Live</p>
              </div>
          </div>
        
          {{-- @break --}}
          @elseif($publish[$i]->Device_ID==$lives->Device_ID AND $lives->Device_Status==1)
          {{-- @php dump($publish[$i]->Device_ID, $lives->Device_ID) @endphp --}}
          <div class="col d-flex justify-content-end pr-1 m-0">
            <p class="text-danger fw-bold">
              <i class="fas fa-power-off" style="font-size: 18px"></i>
            </p>
          </div>
          {{-- @break --}}
          @endif
          @endforeach
        </div>
        
        <div class="container border-radius-lg p-1">
          <iframe style="width:100%" src="../Show-Frame-info/{{$publish[$i]->Publish_ID}}" height="192" width="320" title="Iframe1 "
            id="iframe1"></iframe>
        </div>
      </div>
    </div>
  </div>

  <?php $i++ ?>
  @php
  // array_shift($see);
  @endphp

  @if($i==$count) @break @endif
  <div class="col-lg-5 mb-lg-0 mb-4">
    <div class="card z-index-1" >
      <div class="card-body p-2">
        <div class="row">
          <div class="col">
            <h5 class="ms-2 mt-0 mb-2">{{$comp[$i]}} </h5>
          </div>
          @foreach($see as $lives)

          @if($publish[$i]->Device_ID==$lives->Device_ID AND $lives->Device_Status==0)
          {{-- @php dump($publish[$i]->Device_ID, $lives->Device_ID) @endphp --}}
          <div class="col d-flex justify-content-end pr-1 m-0">
            <div class=" border border-3 border-success text-success p-1">
              <p class="fw-bold mb-0">Live</p>
            </div>
          </div>
          @php
        
          // array_shift($see);
          @endphp
          {{-- @break --}}
          @elseif($publish[$i]->Device_ID==$lives->Device_ID AND $lives->Device_Status==1)
          {{-- @php dump($publish[$i]->Device_ID, $lives->Device_ID) @endphp --}}
          <div class="col d-flex justify-content-end pr-1 m-0">
            <p class="  text-danger fw-bold">
              <i class="fas fa-power-off" style="font-size: 18px"></i>
            </p> 
            {{-- <span class="badge badge-sm bg-gradient-success"><p class="m-0 p-0">LIVE</p></span> --}}
          </div>
          @php
    
          // array_shift($see);
          @endphp
          {{-- @break --}}
          @endif
          @endforeach
        </div>
        <div class="border-radius-lg p-1">
          <iframe style="width:100%;" class="" src="../Show-Frame-info/{{$publish[$i]->Publish_ID}}" height="192" width="320" title="Iframe2 "
            id="iframe1"></iframe>
        </div>
      </div>

      {{-- @foreach($see as $lives)

      @if($publish[$i]->Device_ID==$lives->Device_ID AND $lives->Device_Status==0)
      <div class="d-flex justify-content-around">
        <div class="greendot" id="dot"></div>
      </div>
      @php
      array_shift($see);
      @endphp
      @break
      @else
      <div class="d-flex justify-content-around">
        <div class="reddot" id="dot"></div>
      </div>
      @php
      array_shift($see);
      @endphp
      @break
      @endif
      @endforeach --}}
    </div>
  </div>
  </div>
  @endfor












  @endsection
  @push('dashboard')

  @endpush

  <script>
    function Check(){
      var iframe = document.getElementById('iframe1').all();
      iframe.src = iframe.src;
    }
  </script>