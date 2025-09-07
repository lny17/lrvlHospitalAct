<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('medication_patient', function (Blueprint $table){
            $table->id();
            $table->string('dosage');
            $table->date('start_date');
            $table->date('end_date');
            $table->dateTime('appointment_date');
            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('medication_id');
            $table->timestamps();

            $table->foreign('patient_id')
            ->references('id')->on('patients')
            ->onDelete('cascade');

            $table->foreign('medication_id')
            ->references('id')->on('medications')
            ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medications_patient');
    }
};
