<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_master_tbls', function (Blueprint $table) {
            $table->unsignedBigInteger('Company_ID')->autoIncrement();
            $table->string('Company_Name');
            $table->string('Company_Email')->unique();
            $table->unsignedBigInteger('Company_Contact_No')->nullable();
            $table->string('Company_Address')->nullable();
            $table->integer('Company_LAT')->nullable();
            $table->integer('Company_LONG')->nullable();
            // $table->foreignId('Company_Master_user_ID')->constrained(table:'user_master_tbls',column:'User_ID')->onUpdate('cascade')->onDelete('cascade');
            $table->uuid('Company_Token');
            $table->string('Company_Password');
            $table->dateTime('Company_Account_Validity')->nullable();
            $table->boolean('Company_Account_Suspend')->default(0);

            $table->timestamps();
        });

        DB::table('company_master_tbls')->insert([
            'Company_Name' => 'Vertaxis',
            'Company_Email' =>'admin@vertaxis.in',
            'Company_Contact_No'=>789632541,
            'Company_Address' => 'Pune',
            'Company_LAT' => 18.45971,
            'Company_LONG' => 73.8132399,
            'Company_Token'=>Str::uuid(),
            'Company_Password'=>Hash::make('admin123'),
            'Company_Account_Validity'=>now(),
            'Company_Account_Suspend'=>false,
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('company_master_tbls');
    }
};
