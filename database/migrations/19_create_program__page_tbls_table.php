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
        Schema::create('program__page_tbls', function (Blueprint $table) {
            $table->unsignedBigInteger('Page_ID')->autoIncrement();
            $table->foreignId('Program_ID')->nullable()->constrained(table:'program_master_tbls',column:'Program_ID')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('Page_Template_ID')->nullable()->constrained(table:'program__template_tbls',column:'Template_ID')->onUpdate('cascade')->onDelete('cascade');
            $table->integer('Data_Service_ID')->nullable();
            $table->string('Page_Header_Name')->nullable();
            
            $table->string('Page_Header_Size')->nullable();
            $table->string('Page_Header_Color')->nullable();
            $table->integer('Page_Header_XPos')->nullable();
            $table->integer('Page_Header_YPos')->nullable();
            $table->string('Table_Border_Color')->nullable();
            $table->string('Data_Font_Size')->nullable();
            $table->string('Data_Font_Color')->nullable();
            $table->string('Page_Footer_Name')->nullable();
            $table->string('Page_Footer_Color')->nullable();
            $table->string('Page_Footer_Scrolling')->nullable();

            $table->string('Page_Name')->nullable();
            $table->integer('Page_Change_Interval')->nullable();
            $table->string('Page_Background_image')->nullable();
            $table->string('Page_Logo')->nullable();
            $table->integer('Page_Data_Refresh_Interval')->nullable();
            $table->integer('Page_Data_Flip_Interval')->nullable();
            $table->integer('Input_Data_Type');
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
        Schema::dropIfExists('program__page_tbls');
    }
};
