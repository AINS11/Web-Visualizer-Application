<?php

use App\Http\Controllers\API_Data_service;
use App\Http\Controllers\API_Dashboard_Info;
use App\Http\Controllers\API_Data_Info;
use App\Http\Controllers\API_Table_Info;
use App\Http\Controllers\Show\Display_Show;
use App\Http\Controllers\API_Frame_Info;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Route::post('getdata/{id}',[postservice::class,'store']);
Route::post('FeedData/Data_Service_Info/{id}/{id2}/{id3}',[API_Data_service::class,'Send']); //{Done}Data_Service.json
Route::get('Show/Data_Service_Info/{id}/{id2}/{id3}',[API_Data_service::class,'Check']);//{Done} Show Dataservice
Route::get('live/Data_Service_Info/{id}/{id2}/{id3}',[API_Data_service::class,'Checklive']);//{Done} Show Dataservice

Route::get('/Device/Frame_info/{id}/{id2}/{id3}',[API_Frame_Info::class,'feed']);//{Done}Frame_Config.json
Route::get('/Show/Frame_info/{id}/{id2}/{id3}',[API_Frame_Info::class,'frame']);//{Done}Frame_Config.json
// Route::get('/Frame_info/{id}/{id2}/{id3}',[Display_Show::class,'show']);

Route::get('/Device/Data_info/{id}/{id2}/{id3}',[API_Data_Info::class,'feed']);//{Done}Data_Info.json
Route::get('/Show/Data_info/{id}/{id2}/{id3}',[API_Data_Info::class,'data']);//{Done}Data_Info.json
Route::get('/Showlive/Data_info/{id}/{id2}/{id3}',[API_Data_Info::class,'feedlive']);//{Done}Data_Info.json

Route::get('/JS/Table_info/{id}/{id2}/{id3}',[API_Table_Info::class,'table']);//{Done}Table_Info.js
Route::get('/JS/Table_live_info/{id}/{id2}/{id3}',[API_Table_Info::class,'tableframe']);//{Done}Table_Info.js

Route::get('/Dashboard/Dashboard_info/{id}/{id2}/{id3}',[API_Dashboard_Info::class]);//Dashboard_info.json