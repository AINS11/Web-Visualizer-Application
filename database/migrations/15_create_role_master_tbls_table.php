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
        Schema::create('role_master_tbls', function (Blueprint $table) {
            $table->unsignedBigInteger('Role_ID')->autoIncrement();
            $table->string('Role_Name');
            $table->string('Role_Description')->nullable();
            $table->foreignId('App_Access_ID')->nullable()->constrained(table: 'app_access_tbls', column: 'Access_ID')->onUpdate('cascade')->onDelete('cascade');  
            $table->timestamps();
        });

        // $cc=DB::table('role_master_tbls')
        // ->select('role_master_tbls.*','app_access_tbls.Access_ID as App_Access_ID')
        // ->leftJoin('role_master_tbls','role_master_tbls.Role_ID','app_access_tbls.Access_ID')
        // ->get();

        DB::table('role_master_tbls')->insert([
            'Role_Name' => 'SuperAdmin',
            'App_Access_ID'=>1,
        ]);
        DB::table('role_master_tbls')->insert([
            'Role_Name' => 'Admin',
            'App_Access_ID'=>2,
        ]);
        DB::table('role_master_tbls')->insert([
            'Role_Name' => 'User',
            'App_Access_ID'=>3,
        ]);

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('role_master_tbls');
    }
};
