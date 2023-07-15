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
        Schema::create('program__template_tbls', function (Blueprint $table) {
            $table->unsignedBigInteger('Template_ID')->autoIncrement();
            $table->string('Template_Name')->nullable();
            $table->string('Template_Image')->nullable();
            $table->string('Template_js_File_Path')->nullable();
            $table->string('Template_Version')->nullable();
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
        Schema::dropIfExists('program__template_tbls');
    }
};
