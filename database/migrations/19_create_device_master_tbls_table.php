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
        Schema::create('device_master_tbls', function (Blueprint $table) {

            $table->unsignedBigInteger('Device_ID')->autoIncrement();
            $table->foreignId('Company_ID')->nullable()->constrained(table:'company_master_tbls',column:'Company_ID')->onUpdate('cascade')->onDelete('cascade');
            $table->string('Device_Name')->nullable();
            $table->integer('Device_FrameHeight')->default(0);
            $table->integer('Device_FrameWidth')->default(0);
            $table->integer('Device_Frame_Xpos')->default(0);
            $table->integer('Device_Frame_Ypos')->default(0);
            $table->integer('Device_Cols')->default(0);
            $table->integer('Device_Rows')->default(0);
            $table->foreignId('Device_Type_ID')->constrained(table:'device__type_tbls',column:'Device_Type_ID')->onUpdate('cascade')->onDelete('cascade');
            $table->string('Device_Frame_BGColor')->nullable();
            $table->string('Device_Frame_HeadColor')->nullable();
            $table->string('Device_Frame_Image_Path')->nullable();
            $table->text('Device_Description')->nullable();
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
        Schema::dropIfExists('device_master_tbls');
    }
};
