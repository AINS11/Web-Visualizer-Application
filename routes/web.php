<?php

use App\Http\Controllers\device_manage_input;
use App\Http\Controllers\admin_permission;
use App\Http\Controllers\admin_permission_edit;
use App\Http\Controllers\API_Data_service;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\company_input;
use App\Http\Controllers\Search;
use App\Http\Controllers\Company_edit;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\permission_edit;
use App\Http\Controllers\InfoUserController;
use App\Http\Controllers\User_edit;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ResetController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\companyManagement;
use App\Http\Controllers\companyuseredit;
use App\Http\Controllers\companyusersubmit;
use App\Http\Controllers\Config_program;
use App\Http\Controllers\custom_data_edit;
use App\Http\Controllers\custom_data_input;
use App\Http\Controllers\data_service_input;
use App\Http\Controllers\Device_edit;
use App\Http\Controllers\permission as ControllersPermission;
use App\Http\Controllers\data_service_edit;
use App\Http\Controllers\display_publish_input;
use App\Http\Controllers\user_input;
use App\Http\Controllers\program_input;
use App\Http\Controllers\program_edit;
use App\Http\Controllers\display_publish_edit;
use App\Http\Controllers\Show\Display_Show;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Contracts\Permission;
use Symfony\Component\Console\Input\Input;

use function Ramsey\Uuid\v1;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::group(['middleware' => ['auth']], function () {


	//SuperAdmin Dashboard------------------------------------------------------------


	Route::get('dashboard', function () {
		return view('dashboard');
	})->name('dashboard');

	Route::get('home', function () {
		return view('dashboard');
	})->name('home');

	Route::get('Suspend', function () {
		return view('Suspend/Account_suspend');
	})->name('Suspend');

	Route::get('user-management', function () {
		return view('SuperAdmin/user_Management');
	})->name('user_Management');

	Route::get('Program', function() {
		return view('SuperAdmin/Program');
	})->name('Program');

	Route::get('Device-Manage', function() {
		return view('SuperAdmin/Device_Manage');
	})->name('Device_Manage');

	Route::get('Company-management', function () {
		return view('SuperAdmin/Company_management');
	})->name('Company_management');

	Route::get('Display-publish', function () {
		return view('SuperAdmin/Data_publish');
	})->name('Display-publish');

	Route::get('Data-service-management', function () {
		return view('SuperAdmin/Data_service_management');
	})->name('Data_service');

	Route::get('trash', function () {
		return view('SuperAdmin/Trash/Bin');
	})->name('trash');

	Route::get('Company-trash', function () {
		return view('SuperAdmin/Trash/Company_bin');
	})->name('Company-trash');

	Route::get('Permission-trash', function () {
		return view('SuperAdmin/Trash/Permission_bin');
	})->name('Permission-trash');

	Route::get('Program-trash', function () {
		return view('SuperAdmin/Trash/Program_bin');
	})->name('Program-trash');

	Route::get('Data-Service-trash', function () {
		return view('SuperAdmin/Trash/Data_service_bin');
	})->name('Data-Service-trash');

	Route::get('Custom-Service-trash', function () {
		return view('SuperAdmin/Trash/Custom_service_bin');
	})->name('Custom-Service-trash');

	Route::get('Display-Publish-trash', function () {
		return view('SuperAdmin/Trash/Display_publish_bin');
	})->name('Display-Publish-trash');

	Route::get('edit-user', function () {
		return view('SuperAdmin/Crud/edit_user');
	})->name('edit-user');

	Route::get('Edit-Permission', function () {
		return view('SuperAdmin/Crud/edit_permission');
	})->name('edit-permission');

	Route::get('Edit-Program', function () {
		return view('SuperAdmin/Crud/edit_program');
	})->name('Edit-Program');

	Route::get('Edit-Company', function () {
		return view('/SuperAdmin/Crud/edit_company');
	})->name('Edit-Company');

	Route::get('Edit-Data-Service', function () {
		return view('/SuperAdmin/Crud/edit_dataservice');
	})->name('Edit-Data-Service');

	Route::get('Edit-Device', function () {
		return view('/SuperAdmin/Crud/edit_device');
	})->name('Edit-Device');
	
	Route::get('Add-User', function () {
		return view('/SuperAdmin/Inputs/User_Input');
	})->name('Add-user-input');

	Route::get('Add-Company', function () {
		return view('/SuperAdmin/Inputs/Company_input');
	})->name('Add-company-input');

	Route::get('Add-Permission',function(){
		return view('/SuperAdmin/Inputs/Permission_input');
	})->name('Add-Permission-input');

	Route::get('Add-Data',function(){
		return view('/SuperAdmin/Inputs/Data_service_input');
	})->name('Add-Data');

	Route::get('Add-Display',function(){
		return view('/SuperAdmin/Inputs/Display_publish_input');
	})->name('Add-Display');

	Route::get('Add-Custom-Data',function(){
		return view('/SuperAdmin/Inputs/Custom_data_input');
	})->name('Add-Custom-Data');

	Route::get('Add-Program',function(){
		return view('/SuperAdmin/Inputs/Program_input');
	})->name('Add-Program');

	Route::get('Permission', function () {
		return view('/SuperAdmin/Permission/Permission');
	})->name('Permission');

	Route::get('Device-Input', function () {
		return view('/SuperAdmin/Inputs/Device_input');
	})->name('Device-Input');

	Route::get('Device-Trash', function () {
		return view('/SuperAdmin/Trash/Device_bin');
	})->name('Device-Trash');


	Route::get('Custom-Data-Service', function () {
		return view('/SuperAdmin/Custom_data_service');
	})->name('Custom-Data-Service');



	
	//dashboard and home controller---------------------------------------------------------------------


	Route::get('home', [HomeController::class, 'home']);
	Route::get('dashboard',[Display_Show::class,'Dash'])->name('dashboard');


	//User-Management controller-----------------------------------------------------------------------

	Route::get('/edit/{id}', [User_edit::class, 'Edit'])->name('edit');
	Route::put('/update/{id}', [User_edit::class, 'Update'])->name('update');
	Route::delete('/delete/{id}', [User_edit::class, 'Delete'])->name('delete');
	Route::get('restore/{id}', [User_edit::class, 'Restore'])->name('restore');
	Route::get('/trash', [User_edit::class, 'Bin'])->name('Bin');
	Route::get('/trash/delete/{id}', [User_edit::class, 'Deleteforever'])->name('Deleteforever');
	Route::get('/Add-User', [user_input::class, 'Company'])->name('Company');
	Route::post('User-Input/Submit', [user_input::class, 'userinput'])->name('userinput');
	Route::get('user-management', [user_input::class, 'usersubmit'])->name('usersubmit');

	Route::post('Search-User',[Search::class,'Search_user'])->name("Search.user");

	//Permission--------------------------------------------------------------------------------------------

	Route::get('Add-Permission/', [ControllersPermission::class, 'check'])->name('check');
	Route::post('Permission/Submit', [ControllersPermission::class, 'perinput'])->name('perinput');
	Route::get('/Permission', [ControllersPermission::class, 'persubmit'])->name('persubmit');
	Route::get('/permission-edit/{id}', [permission_edit::class, 'Edit'])->name('permission.edit');
	Route::delete('/permission-delete/{id}', [permission_edit::class, 'Delete'])->name('permission.delete');
	Route::get('/permission-deleteforever/{id}', [permission_edit::class, 'Deleteforever'])->name('permission.deleteforever');
	Route::get('/permission-restore/{id}', [permission_edit::class, 'Restore'])->name('permission.restore');
	Route::get('/Permission-trash', [permission_edit::class, 'Bin'])->name('permission.bin');
	Route::put('/Permission-update/{id}', [permission_edit::class, 'Update'])->name('permission.update');

	Route::post('Search',[Search::class,'search'])->name("Search.permission");
	Route::get('Remove/{id}',[ControllersPermission::class, 'AssignedSA'])->name('SAremove.RemoveAssign');

	//Company-Management controller-------------------------------------------------------------------

	Route::get('Company-management', [companyManagement::class, 'CompanyDisplay'])->name('CompanyDisplay');
	Route::get('Company/{id}',[Company_edit::class, 'Edit'])->name('company.edit');
	Route::put('Company/Companyupdate/{id}',[Company_edit::class,'Update'])->name('company.update');
	Route::delete('Companydelete/{id}',[Company_edit::class,'Delete'])->name('company.delete');
	Route::get('Companyrestore/{id}', [Company_edit::class, 'Restore'])->name('company.restore');
	Route::get('Company-trash', [Company_edit::class, 'Bin'])->name('company.Bin');
	Route::get('/Company/delete/{id}', [Company_edit::class, 'Deleteforever'])->name('company.Deleteforever');
	Route::post('Company-Input/Submit',[Company_input::class,'companyinput'])->name('companyinput');

	
	Route::post('Search-Company',[Search::class,'Search_company'])->name("Search.company");

	//Device-Manage---------------------------------------------------------------------------------------

	Route::get('Device-Input',[device_manage_input::class,'check'])->name('Device');
	Route::post('Device-Input/submit',[device_manage_input::class,'input'])->name('Device.input');
	Route::get('Device-Manage',[device_manage_input::class,'Put'])->name('Device.Put');
	Route::get('Device-Trash',[Device_edit::class,'Bin'])->name('Device.Bin');
	Route::get('Device-DeleteForever/{id}',[Device_edit::class,'Deleteforever'])->name('Device.deleterorever');
	Route::delete('Device-Delete/{id}',[Device_edit::class,'Delete'])->name('Device.Delete');
	Route::get('Device-Restore/{id}',[Device_edit::class,'Restore'])->name('Device.Restore');
	Route::get('Edit-Device/{id}',[Device_edit::class,'Edit'])->name('Device.Edit');
	Route::put('Device-Update/{id}',[Device_edit::class,'Update'])->name('Device.Update');

	
	Route::post('Search-Device',[Search::class,'Search_device'])->name("Search.device");

	//Data-Service-Manage--------------------------------------------------------------------------------

	Route::get('Add-Data',[data_service_input::class,'check'])->name('Data');
	Route::post('Add-Data/submit',[data_service_input::class,'input'])->name('Data.input');
	Route::get('Data-service-management',[data_service_input::class,'show'])->name('Data.show');
	Route::get('Data-service-edit/{id}',[data_service_edit::class,'edit'])->name('Data.edit');
	Route::put('Data-service-edit/Data-service-update/{id}',[data_service_edit::class,'update'])->name('Data.update');
	Route::delete('Data-service-delete/{id}',[data_service_edit::class,'delete'])->name('Data.delete');
	Route::get('Data-Service-trash',[data_service_edit::class,'bin'])->name('Data.bin');
	Route::get('Data-Service-restore/{id}',[data_service_edit::class,'restore'])->name('Data.restore');
	Route::get('Data-deleteforever/{id}',[data_service_edit::class,'deleteforever'])->name('Data.deleteforever');

	
	Route::post('Search-Data',[Search::class,'Search_data'])->name("Search.data");

	//Custom-Data-Service-Manage----------------------------------------------------------------------

	Route::get('Add-Custom-Data',[custom_data_input::class,'check'])->name('Custom');
	Route::post('Add-Custom/submit',[custom_data_input::class,'input'])->name('Custom.input');
	Route::get('Custom-Data-Service',[custom_data_input::class,'show'])->name('Custom.show');
	Route::get('Custom-Data-edit/{id}',[custom_data_edit::class,'edit'])->name('Custom.edit');
	Route::put('Custom-Data-edit/Custom-Data-update/{id}',[custom_data_edit::class,'update'])->name('Custom.update');
	Route::delete('Custom-Data-delete/{id}',[custom_data_edit::class,'delete'])->name('Custom.delete');
	Route::get('Custom-Service-trash',[custom_data_edit::class,'bin'])->name('Custom.bin');
	Route::get('Custom-Service-restore/{id}',[custom_data_edit::class,'restore'])->name('Custom.restore');
	Route::get('Custom-deleteforever/{id}',[custom_data_edit::class,'deleteforever'])->name('Custom.deleteforever');

	
	Route::post('Search-Custom',[Search::class,'Search_custom'])->name("Search.custom");

	//Program------------------------------------------------------------------------------------------

	Route::get('Add-Program',[program_input::class,'check'])->name('Program.check');
	Route::get('Program',[program_input::class,'show'])->name('Program.show');
	Route::post('Add-Program/submit',[program_input::class,'input'])->name('Program.input');
	Route::get('Edit-Program/{id}',[program_edit::class,'edit'])->name('Program.edit');
	Route::put('Edit-Program/Update-Program/{id}',[program_edit::class,'update'])->name('Program.update');
	Route::delete('Delete-Program/{id}',[program_edit::class,'delete'])->name('Program.delete');
	Route::get('Program-trash',[program_edit::class,'bin'])->name('Program.bin');
	Route::get('Program-restore/{id}',[program_edit::class,'restore'])->name('Program.restore');
	Route::get('Program-deleteforever/{id}',[program_edit::class,'deleteforever'])->name('Program.deleteforever');

	
	Route::post('Search-Program',[Search::class,'Search_program'])->name("Search.program");

	//DisplayPublish------------------------------------------------------------------------------------

	Route::get('Add-Display',[display_publish_input::class,'check'])->name('display.check');
	Route::get('Display-publish',[display_publish_input::class,'show'])->name('display.show');
	Route::post('Add-Display/submit',[display_publish_input::class,'input'])->name('display.input');
	Route::get('Edit-Display/{id}',[display_publish_edit::class,'edit'])->name('display.edit');
	Route::put('Edit-Display/Update-Display/{id}',[display_publish_edit::class,'update'])->name('display.update');
	Route::delete('Delete-Display/{id}',[display_publish_edit::class,'delete'])->name('display.delete');
	Route::get('Display-Publish-trash',[display_publish_edit::class,'bin'])->name('display.bin');
	Route::get('Display-restore/{id}',[display_publish_edit::class,'restore'])->name('display.restore');
	Route::get('Display-deleteforever/{id}',[display_publish_edit::class,'deleteforever'])->name('display.deleteforever');


	Route::post('Search-Publish',[Search::class,'Search_publish'])->name("Search.publish");

	//--------------------------------------------------------------------------------------------------
	//--------------------------------------------------------------------------------------------------
	//Admin Dashboard
	
	Route::get('Admin-dashboard', function () {
		return view('Admin/dashboard');
	})->name('Admin-dashboard');
	
	Route::get('Admin-home', function () {
		return view('Admin/dashboard');
	})->name('Admin-home');

	Route::get('Company-User-Manage', function () {
		return view('Admin/Company_user_manage');
	})->name('	');

	Route::get('Company-Publish', function() {
		return view('Admin/Company_publish');
	})->name('Company-Publish');

	Route::get('Company-Media-File', function () {
		return view('Admin/Company_media_file');
	})->name('Company-Media-File');

	Route::get('Company-Program', function () {
		return view('Admin/Company_program');
	})->name('Company-Program');

	Route::get('Company-Custom-Data-Service', function () {
		return view('Admin/Company_custom_data_service');
	})->name('Company-Custom-Data-Service');

	Route::get('Company-Display', function () {
		return view('Admin/Company_display');
	})->name('Company-Display');

	Route::get('Company-Data-Service', function () {
		return view('Admin/Company_data_service');
	})->name('Company-Data-Service');
	
	Route::get('Admin-Company-Add', function () {
		return view('Admin/Inputs/Admin_companyinput');
	})->name('Admin-CompanyAdd');

	Route::get('Admin-Company-Trash', function () {
		return view('Admin/Trash/Admin_companybin');
	})->name('Admin-Companytrash');

	Route::get('Admin-Company-Permission', function () {
		return view('/Admin/Permission/Admin_permission');
	})->name('Admin-Company-Permission');

	Route::get('Admin-Permission-Add', function () {
		return view('/Admin/Inputs/Admin_permissioninput');
	})->name('Admin-Permission-Add');

	Route::get('Admin-Add-Data', function () {
		return view('/Admin/Inputs/Admin_dataservice');
	})->name('Admin-Add-Data');

	Route::get('Admin-Add-Program', function () {
		return view('/Admin/Inputs/Admin_programinput');
	})->name('Admin-Add-Program');

	Route::get('Admin-Add-Publish', function () {
		return view('/Admin/Inputs/Admin_publishinput');
	})->name('Admin-Add-Publish');
	
	Route::get('Admin-AddCustom-Data', function () {
		return view('/Admin/Inputs/Admin_customdatainput');
	})->name('Admin-AddCustom-Data');

	Route::get('Admin-Add-Display', function () {
		return view('/Admin/Inputs/Admin_displayinput');
	})->name('Admin-Add-Display');

	Route::get('Admin-Permission-Bin', function () {
		return view('/Admin/Trash/Admin_permissionbin');
	})->name('Admin-Permission-Bin');

	Route::get('Admin-Program-Bin', function () {
		return view('/Admin/Trash/Admin_programbin');
	})->name('Admin-Program-Bin');

	Route::get('Admin-Data-Service-trash', function () {
		return view('/Admin/Trash/Admin_dataservicebin');
	})->name('Admin-Data-Service-trash');

	Route::get('Admin-Display-trash', function () {
		return view('/Admin/Trash/Admin_displaybin');
	})->name('Admin-Display-trash');

	Route::get('Admin-Custom-Service-trash', function () {
		return view('/Admin/Trash/Admin_customdatabin');
	})->name('Admin-Custom-Service-trash');

	Route::get('Admin-Publish-Bin', function () {
		return view('/Admin/Trash/Admin_publishbin');
	})->name('Admin-Publish-Bin');


	Route::get('table', function () {
		return view('tables');
	})->name('table');


	
	Route::get('Configure-Program', function () {
		return view('/Admin/Configuration/Program_config');
	})->name('Configure-Program');


		

	//Admin-dashboard------------------------------------------------------------------

	Route::get('Admin-dashboard',[Display_Show::class,'Dash'])->name('Dash');



	//User-Management controller----------------------------------------------------------

		Route::get('Company-User-Manage',[companyusersubmit::class,'companyusersubmit'])->name('companysubmit');
		Route::get('Company-edit/{id}', [companyuseredit::class, 'Edit'])->name('admincompany.edit');
		Route::put('Company-update/{id}', [companyuseredit::class, 'Update'])->name('admincompany.update');
		Route::delete('Company-delete/{id}', [companyuseredit::class, 'Delete'])->name('admincompany.delete');
		Route::get('Company-restore/{id}', [companyuseredit::class, 'Restore'])->name('admincompany.restore');
		Route::get('Admin-Company-Trash', [companyuseredit::class, 'Bin'])->name('admincompany.Bin');
		Route::get('Company-Trash/{id}', [companyuseredit::class, 'Deleteforever'])->name('admincompany.Deleteforever');
		Route::get('Admin-Company-Add', [companyusersubmit::class, 'check'])->name('admincompany.add');
		Route::post('Company-user-Input/Submit', [companyusersubmit::class, 'companyuserinput'])->name('admincompany.userinput');

	//Company-Permission------------------------------------------------------------------------------

		Route::get('Admin-Permission-Add/', [admin_permission::class, 'check'])->name('AdminPermission.check');
		Route::post('Company-Permission/Submit', [admin_permission::class, 'perinput'])->name('AdminPermission.perinput');
		Route::get('Admin-Company-Permission', [admin_permission::class, 'persubmit'])->name('AdminPermission.persubmit');
		Route::get('Admin-permission-edit/{did}', [admin_permission_edit::class, 'Edit'])->name('AdminPermission.permission.edit');
		Route::delete('Admin-permission-delete/{id}', [admin_permission_edit::class, 'Delete'])->name('AdminPermission.permission.delete');
		Route::get('Admin-permission-deleteforever/{id}', [admin_permission_edit::class, 'Deleteforever'])->name('AdminPermission.deleteforever');
		Route::get('Admin-permission-restore/{id}', [admin_permission_edit::class, 'Restore'])->name('AdminPermission.restore');
		Route::get('Admin-Permission-Bin',[admin_permission_edit::class, 'Bin'])->name('AdminPermission.bin');
		Route::post('Admin-permission-edit/Admin-Permission-update/{id}',[admin_permission_edit::class, 'Update'])->name('AdminPermission.update');

		Route::get('Remove-Assigned/{id}',[admin_permission::class, 'RemoveAssign'])->name('admin.RemoveAssign');


	//Company Data Service-----------------------------------------------------------------------------------------------

		Route::get('Admin-Add-Data',[data_service_input::class,'check'])->name('AdminData');
		Route::post('Admin-Add-Data/submit',[data_service_input::class,'input'])->name('AdminData.input');
		Route::get('Company-Data-Service',[data_service_input::class,'show'])->name('AdminData.show');
		Route::get('Admin-Data-service-edit/{id}',[data_service_edit::class,'edit'])->name('AdminData.edit');
		Route::put('Admin-Data-service-edit/Data-service-update/{id}',[data_service_edit::class,'update'])->name('AdminData.update');
		Route::delete('Admin-Data-service-delete/{id}',[data_service_edit::class,'delete'])->name('AdminData.delete');
		Route::get('Admin-Data-Service-trash',[data_service_edit::class,'bin'])->name('AdminData.bin');
		Route::get('Admin-Data-Service-restore/{id}',[data_service_edit::class,'restore'])->name('AdminData.restore');
		Route::get('Admin-Data-deleteforever/{id}',[data_service_edit::class,'deleteforever'])->name('AdminData.deleteforever');

	
	
	//Company-Display-----------------------------------------------------------------------------------------------------

		Route::get('Admin-Add-Display',[device_manage_input::class,'check'])->name('AdminDisplay');
		Route::post('Admin-Display-Input/submit',[device_manage_input::class,'input'])->name('AdminDisplay.input');
		Route::get('Company-Display',[device_manage_input::class,'Put'])->name('AdminDisplay.Put');
		Route::get('Admin-Display-trash',[Device_edit::class,'Bin'])->name('AdminDisplay.Bin');
		Route::get('Admin-Display-DeleteForever/{id}',[Device_edit::class,'Deleteforever'])->name('AdminDisplay.deleterorever');
		Route::delete('Admin-Display-Delete/{id}',[Device_edit::class,'Delete'])->name('AdminDisplay.Delete');
		Route::get('Admin-Display-Restore/{id}',[Device_edit::class,'Restore'])->name('AdminDisplay.Restore');
		Route::get('Admin-Edit-Display/{id}',[Device_edit::class,'Edit'])->name('AdminDisplay.Edit');
		Route::put('Admin-Display-Update/{id}',[Device_edit::class,'Update'])->name('AdminDisplay.Update');



	//Company-Custom-Data-Service----------------------------------------------------------------------

		Route::get('Admin-AddCustom-Data',[custom_data_input::class,'check'])->name('AdminCustom');
		Route::post('Admin-Add-Custom/submit',[custom_data_input::class,'input'])->name('AdminCustom.input');
		Route::get('Company-Custom-Data-Service',[custom_data_input::class,'show'])->name('AdminCustom.show');
		Route::get('Admin-Custom-Data-edit/{id}',[custom_data_edit::class,'edit'])->name('AdminCustom.edit');
		Route::put('Admin-Custom-Data-edit/Custom-Data-update/{id}',[custom_data_edit::class,'update'])->name('AdminCustom.update');
		Route::delete('Admin-Custom-Data-delete/{id}',[custom_data_edit::class,'delete'])->name('AdminCustom.delete');
		Route::get('Admin-Custom-Service-trash',[custom_data_edit::class,'bin'])->name('AdminCustom.bin');
		Route::get('Admin-Custom-Service-restore/{id}',[custom_data_edit::class,'restore'])->name('AdminCustom.restore');
		Route::get('Admin-Custom-deleteforever/{id}',[custom_data_edit::class,'deleteforever'])->name('AdminCustom.deleteforever');



	//Company Program------------------------------------------------------------------------------------------

		Route::get('Admin-Add-Program',[program_input::class,'check'])->name('AdminProgram.check');
		Route::get('Company-Program',[program_input::class,'show'])->name('AdminProgram.show');
		Route::post('Admin-Add-Program/submit',[program_input::class,'input'])->name('AdminProgram.input');
		Route::get('Admin-Edit-Program/{id}',[program_edit::class,'edit'])->name('AdminProgram.edit');
		Route::put('Admin-Edit-Program/Update-Program/{id}',[program_edit::class,'update'])->name('AdminProgram.update');
		Route::delete('Admin-Delete-Program/{id}',[program_edit::class,'delete'])->name('AdminProgram.delete');
		Route::get('Admin-Program-Bin',[program_edit::class,'bin'])->name('AdminProgram.bin');
		Route::get('Admin-Program-restore/{id}',[program_edit::class,'restore'])->name('AdminProgram.restore');
		Route::get('Admin-Program-deleteforever/{id}',[program_edit::class,'deleteforever'])->name('AdminProgram.deleteforever');



	//Company DisplayPublish------------------------------------------------------------------------------------

		Route::get('Admin-Add-Publish',[display_publish_input::class,'check'])->name('AdminPublish.check');
		Route::get('Company-Publish',[display_publish_input::class,'show'])->name('AdminPublish.show');
		Route::post('Admin-Add-Publish/submit',[display_publish_input::class,'input'])->name('AdminAdminPublishdisplay.input');
		Route::get('Admin-Edit-Publish/{id}',[display_publish_edit::class,'edit'])->name('AdminPublish.edit');
		Route::put('Admin-Edit-Publish/Update-Display/{id}',[display_publish_edit::class,'update'])->name('AdminPublish.update');
		Route::delete('Admin-Delete-Publish/{id}',[display_publish_edit::class,'delete'])->name('AdminPublish.delete');
		Route::get('Admin-Publish-Bin',[display_publish_edit::class,'bin'])->name('AdminPublish.bin');
		Route::get('Admin-Publish-restore/{id}',[display_publish_edit::class,'restore'])->name('AdminPublish.restore');
		Route::get('Admin-Publish-deleteforever/{id}',[display_publish_edit::class,'deleteforever'])->name('AdminPublish.deleteforever');


	//Configure(Program-Page)-------------------------------------------------------------------------------------
		
		Route::get("Configure-Program/{id}",[Config_program::class,'config'])->name('Config.program');
		Route::post("/Submit/{id}",[Config_program::class,'input'])->name('Config.input');

	

	
	
	//User====================================================================================================================

	Route::get('User-dashboard', function () {
		return view('User/dashboard');
	})->name('User-dashboard');

	//Admin-dashboard----------------------------------------------------------

	Route::get('User-dashboard',[Display_Show::class,'user_dash'])->name('UserDash');




	Route::get('static-sign-in', function () {
		return view('static-sign-in');
	})->name('sign-in');

	Route::get('static-sign-up', function () {
		return view('static-sign-up');
	})->name('sign-up');



//API------------------------------------------------------------------------------------------------
	
	
// Route::post('/API/FeedData/Data_Service_Info/{CompanyID}/{Service_ID}/{DashboardInfo.json}',[API_Data_service::class,'Send'])->name('Data_Service');
// Route::post('/API/FeedData/Data_Service_Info/{CompanyID}/{Service_ID}/{DashboardInfo.json}',[API_Data_service::class,'Send'])->name('Data_Service');
// Route::post('/API/FeedData/Data_Service_Info/{CompanyID}/{Service_ID}/{DashboardInfo.json}',[API_Data_service::class,'Send'])->name('Data_Service');
// Route::post('/API/FeedData/Data_Service_Info/{CompanyID}/{Service_ID}/{DashboardInfo.json}',[API_Data_service::class,'Send'])->name('Data_Service');



	Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web', 'auth']], function (){
		\Unisharp\LaravelFileManager\Lfm::routes();
	});

	Route::get('/logout', [SessionsController::class, 'destroy']);
	Route::get('/user-profile', [InfoUserController::class, 'create']);
	Route::post('/user-profile', [InfoUserController::class, 'store']);
	Route::get('/login', function () {
		return view('dashboard');
	})->name('sign-up');
});


Route::get('Show-Device', function () {
	return view('/WEB/vertaxis');
})->name('show');

// Route::get('gauge', function () {
// 	return view('/Gauge_Meter/gauge2');
// })->name('gauge');

// Route::get('progressbar', function () {
// 	return view('/Gauge_Meter/ProgressBar');
// })->name('progressbar');

Route::get('Show-Frame-info/{id}',[Display_Show::class,'show'])->name('Show');

Route::get('Frame-info/{id}',[Display_Show::class,'device'])->name('device');


Route::group(['middleware' => 'guest'], function () {
	Route::get('/register', [RegisterController::class, 'create']);
	Route::post('/register', [RegisterController::class, 'store']);
	Route::get('/', [HomeController::class, 'home']);
	Route::get('/login', [SessionsController::class, 'create']);
	Route::post('/session', [SessionsController::class, 'store']);
	Route::get('/login/forgot-password', [ResetController::class, 'create']);
	Route::post('/forgot-password', [ResetController::class, 'sendEmail']);
	Route::get('/reset-password/{token}', [ResetController::class, 'resetPass'])->name('password.reset');
	Route::post('/reset-password', [ChangePasswordController::class, 'changePassword'])->name('password.update');
});

Route::get('/login', function () {
	return view('session/login-session');
})->name('login');
