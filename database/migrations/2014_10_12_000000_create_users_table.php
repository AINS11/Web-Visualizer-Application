<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {        
            $table->id();
            $table->uuid('Uuid');
            $table->foreignId('Company_ID')->nullable()->constrained(table:'company_master_tbls',column:'Company_ID')->onUpdate('cascade')->onDelete('cascade');
            $table->string('name')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->foreignId('User_Role')->nullable()->constrained(table:'role_master_tbls',column:'Role_ID')->onUpdate('cascade')->onDelete('cascade');
            $table->integer('Access_ID')->nullable();
            $table->bigInteger('phone')->nullable();
            $table->string('location')->nullable();
            $table->string('User_Description')->nullable();
            $table->boolean('User_Removable')->default(1);
            $table->rememberToken();
            $table->timestamps();
        });


        DB::table('users')->insert([
            'Company_ID' => 1,
            'name' => 'Vertaxis',
            'email' =>'admin@vertaxis.in',
            'User_Role' =>1,
            'phone'=>789632541,
            'location' => 'Pune',
            'password'=>Hash::make('admin123'),

        ]);
    }

    /**
     * Reverse the migrations.
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
