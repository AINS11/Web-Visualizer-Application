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
        Schema::create('live_device_tbls', function (Blueprint $table) {
            $table->unsignedBigInteger('Device_Status_ID')->autoIncrement();
            $table->foreignId('Company_ID')->nullable()->constrained(table:'company_master_tbls',column:'Company_ID')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('Device_ID')->nullable()->constrained(table:'device_master_tbls',column:'Device_ID')->onUpdate('cascade')->onDelete('cascade');
            $table->dateTime('Device_Comm_Last_Event_on')->nullable();
            $table->boolean('Device_Status')->nullable();
            $table->timestamps();
        });     
    }

    /**
     * Reverse the migrations.
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('live_device_tbls');
    }
};
