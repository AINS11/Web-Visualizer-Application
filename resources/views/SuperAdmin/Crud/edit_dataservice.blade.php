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

    <a href="javascript:history.back()" class="p-2 btn btn-dark "><i class="fa fa-arrow-left p-0"></i></a>


    <div class="card p-3">

        <form method="POST" action="Data-service-update/{{ $input->Service_ID }}">
            @method ('PUT')
            @csrf
            <div>
                <div class="row mb-1">
                    <div class="col-sm">
                        <label for="Service_Name">Service Name</label><sup class="text-danger">*</sup>
                        <input required type="text" class="form-control form-control-sm" placeholder="Service Name"
                            required name="Service_Name" value="{{ $input->Service_Name }}">
                    </div>
                    <div class="col">
                        <label for="Company_ID">Company Name</label><sup class="text-danger">*</sup>
                        <select name="Company_ID" id="" class="form-control form-control-sm">

                            @foreach ($select as $selects)
                                @if ($selects->Company_ID == $input->Company_ID)
                                    <option value="{{ $selects->Company_ID }}" selected
                                        class="bg-secondary text-light text-bold">
                                        {{ $selects->Company_Name }}</option>
                                @else
                                    <option value="{{ $selects->Company_ID }}">{{ $selects->Company_Name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-1">
                    <div class="col">
                        <label for="Service_Input_Type">Service Input Type </label><sup class="text-danger">*</sup>
                        <select name="Service_Input_Type" id="" class="form-control form-control-sm">
                            @foreach ($data as $select)
                                @if ($select->Service_Type_ID == $input->Service_Input_Type)
                                    <option value="{{ $select->Service_Type_ID }}" selected>{{ $select->Service_Type_Name }}
                                    </option>
                                @else
                                    <option value="{{ $select->Service_Type_ID }}">{{ $select->Service_Type_Name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm">
                        <label for="Service_Data">Service Data</label>
                        <textarea name="Service_Data" id="Service_Data" cols="30" rows="1" class="form-control form-control-sm">
                           @if ($input->Service_Input_Type == 1)
@php

    $data = json_decode($input->Service_Data, true);
    
    function arrayToXml($data, $xml) {
  foreach ($data as $key => $value) {
    if (is_array($value)) {
      if (is_numeric($key)) {
        arrayToXml($value, $xml);
      } else {
        $subnode = $xml->addChild($key);
        arrayToXml($value, $subnode);
      }
    } else {
      $xml->addChild($key, $value);
    }
  }
}
    
    $xml = new SimpleXMLElement('<data></data>');
    
    arrayToXml($data, $xml);
    
    $dom = new DOMDocument('1.0');
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    $dom->loadXML($xml->asXML());
    $xmlString = $dom->saveXML();
    
@endphp
        {{ $xmlString }}
@else
@php
    $mod=json_decode($input->Service_Data);
    $format=json_encode($mod,JSON_PRETTY_PRINT);
@endphp
{{ $format }}
@endif
                    </textarea>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-dark mt-2 btn-sm">Submit</button>
        </form>
    </div>
@endsection
