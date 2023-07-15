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
        Schema::create('event_tbls', function (Blueprint $table) {
            $table->unsignedBigInteger('Event_ID')->autoIncrement();
            $table->foreignId('Company_ID')->nullable()->constrained(table:'company_master_tbls',column:'Company_ID')->onUpdate('cascade')->onDelete('cascade');
            $table->json('Event_Log')->nullable();
            $table->dateTime('Event_Date_Time')->nullable();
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
        Schema::dropIfExists('event_tbls');
    }
};
