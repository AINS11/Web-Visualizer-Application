<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
// class ProgrameInputTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('program_master_tbls', function (Blueprint $table) {
            $table->bigIncrements('Program_ID')->autoIncrement();
            $table->foreignId('Company_ID')->nullable()->constrained(table:'company_master_tbls',column:'Company_ID')->onDelete('cascade')->onUpdate('cascade');
            $table->string('Program_Name')->nullable();
            $table->boolean('State')->nullable();   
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
        Schema::dropIfExists('program_inputs');
    }
};
