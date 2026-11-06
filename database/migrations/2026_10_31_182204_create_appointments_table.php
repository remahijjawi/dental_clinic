
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            // Connect appointment to patient
            $table->foreignId('patient_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Appointment Information
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->unsignedInteger('duration')->default(30);

            // Treatment Information
            $table->string('doctor_name')->nullable();
            $table->string('treatment_type')->nullable();
            $table->text('notes')->nullable();

            // Appointment Status
            $table->enum('status', [
                'scheduled',
                'completed',
                'cancelled'
            ])->default('scheduled');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('appointments');
    }
};
