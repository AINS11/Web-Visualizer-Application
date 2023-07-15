<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_access_tbls', function (Blueprint $table) {

            $table->unsignedBigInteger('Access_ID')->autoIncrement();
            $table->integer('Company_ID')->nullable();
            // $table->integer('User_ID')->nullable();
            $table->string('Access_Name')->nullable();
            $table->string('Access_Description')->nullable();
            $table->boolean('SuperAdmin_Dashboard')->default(false);
            $table->boolean('Dashboard')->default(false);
            $table->boolean('User_Manage')->default(false);
            $table->boolean('Device_Manage')->default(false);
            $table->boolean('Program_Manage')->default(false);
            $table->boolean('DataService_Manage')->default(false);
            $table->boolean('DataPublish_Manage')->default(false);
            $table->boolean('Role_manage')->default(false);
            $table->boolean('Access_Manage')->default(false);
            $table->timestamps();
        });

        DB::table('app_access_tbls')->insert([
            'Access_ID'=>1,
            'Access_Name'=>'SuperAdmin',
            'SuperAdmin_Dashboard' => true,
            'Company_ID'=>1,
            'Dashboard'=>true,
            'User_Manage' => true,
            'Device_Manage' =>true,
            'Program_Manage' =>true,
            'DataService_Manage' =>true,
            'DataPublish_Manage'=>true,
            'Role_manage'=>true,
            'Access_Manage'=>true,
        ]);
        DB::table('app_access_tbls')->insert([
            'Access_ID'=>2,
            'Access_Name'=>'Admin',
            'SuperAdmin_Dashboard' => false,
            'Dashboard'=>true,
            'User_Manage' => true,
            'Device_Manage' =>true,
            'Program_Manage' =>true,
            'DataService_Manage' =>true,
            'DataPublish_Manage'=>true,
            'Role_manage'=>true,
            'Access_Manage'=>true,
        ]);
        DB::table('app_access_tbls')->insert([
            'Access_ID'=>3,
            'Access_Name'=>'User',
            'SuperAdmin_Dashboard' => false,
            'Dashboard'=>false,
            'User_Manage' => false,
            'Device_Manage' =>false,
            'Program_Manage' =>true,
            'DataService_Manage' =>false,
            'DataPublish_Manage'=>true,
            'Role_manage'=>false,
            'Access_Manage'=>false,
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('app_access_tbls');
    }
};
