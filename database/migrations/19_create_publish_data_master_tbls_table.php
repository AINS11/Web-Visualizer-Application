<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Ramsey\Uuid\Type\Integer;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('publish_data_master_tbls', function (Blueprint $table) {
            $table->unsignedBigInteger('Publish_ID')->autoIncrement();         
            $table->foreignId('Device_ID')->nullable()->constrained(table:'device_master_tbls',column:'Device_ID')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('Company_ID')->nullable()->constrained(table:'company_master_tbls',column:'Company_ID')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('Program_ID')->nullable()->constrained(table:'program_master_tbls',column:'Program_ID')->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('display_publishes');
    }
};
