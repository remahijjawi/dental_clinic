<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tool_usages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('clinic_id')
                ->constrained('clinics')
                ->cascadeOnDelete();

            $table->foreignId('patient_id')
                ->constrained('patients')
                ->cascadeOnDelete();

            $table->foreignId('tool_id')
                ->constrained('tools')
                ->cascadeOnDelete();

            $table->unsignedInteger('quantity')->default(1);

            // حفظ سعر الأداة وقت استخدامها حتى لا يتغير عند تعديل سعر المخزون
            $table->decimal('unit_price', 10, 2);

            $table->dateTime('used_at');

            $table->timestamps();

            $table->index(['clinic_id', 'patient_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('tool_usages');
    }
};