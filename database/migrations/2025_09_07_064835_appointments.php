<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
         Schema::create('appointments', function (Blueprint $table){
            $table->id();

            $table->unsignedInteger('doctor_id');
            $table->unsignedBigInteger('patient_id');

            $table->date('appointmentDate');
            $table->string('status');
            $table->timestamps();


            $table->foreign('doctor_id')
            ->references('id')->on('doctors')
            ->onDelete('cascade');

            $table->foreign('patient_id')
            ->references('id')->on('patients')
            ->onDelete('cascade');

         });
    }


    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
