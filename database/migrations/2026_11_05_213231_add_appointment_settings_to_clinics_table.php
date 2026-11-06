
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('clinics', function (Blueprint $table) {

            // Clinic working hours
            $table->time('opening_time')->default('09:00:00');

            $table->time('closing_time')->default('17:00:00');

            // Appointment duration in minutes
            $table->unsignedSmallInteger('appointment_duration')
                ->default(30);

            // Working days: 1 = Monday ... 7 = Sunday
            $table->json('working_days')->nullable();

            // Optional break time
            $table->time('break_start')->nullable();

            $table->time('break_end')->nullable();

        });
    }

    public function down()
    {
        Schema::table('clinics', function (Blueprint $table) {

            $table->dropColumn([
                'opening_time',
                'closing_time',
                'appointment_duration',
                'working_days',
                'break_start',
                'break_end',
            ]);

        });
    }
};
