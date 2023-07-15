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
        Schema::create('custom__service__data_tbls', function (Blueprint $table) {
            $table->unsignedBigInteger('Custom_Data_Service_ID')->autoIncrement();
            $table->foreignId('Company_ID')->nullable()->constrained(table:'company_master_tbls', column:'Company_ID')->onUpdate('cascade')->onDelete('cascade');
            $table->string('Custom_Service_Name')->nullable();
            $table->integer('Service_Data_Pull_Method');
            $table->json('Custom_Data')->nullable();
            $table->string('Service_Data_Header');
            $table->string('Service_Data_Request_Content');
            $table->string('Cron_Method');
            $table->string('Custom_API_URL')->nullable();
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
        Schema::dropIfExists('custom__service__data_tbls');
    }
};
