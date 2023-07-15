<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
        Schema::create('data_service_master_tbls', function (Blueprint $table) {
            $table->unsignedBigInteger('Service_ID')->autoIncrement();
            $table->foreignId('Company_ID')->nullable()->constrained(table:'company_master_tbls',column:'Company_ID')->onUpdate('cascade')->onDelete('cascade');
            $table->string('Service_Name')->nullable();
            $table->foreignId('Service_Input_Type')->nullable()->constrained(table:'service__type_tbls',column:'Service_Type_ID')->onUpdate('cascade')->onDelete('cascade'); 
            $table->json('Service_Data')->nullable();
            $table->string('Service_Token')->unique()->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_managers');
    }
};
