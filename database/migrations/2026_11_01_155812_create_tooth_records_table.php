<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tooth_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->unsignedTinyInteger('tooth_number');

            $table->string('condition_status')->default('Healthy');

            $table->string('treatment')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(['patient_id', 'tooth_number']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('tooth_records');
    }
};