<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        $tables = [
            'patients',
            'appointments',
            'doctors',
            'tooth_records',
        ];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('clinic_id')
                    ->nullable()
                    ->constrained('clinics')
                    ->restrictOnDelete();
            });
        }
    }

    public function down()
    {
        $tables = [
            'patients',
            'appointments',
            'doctors',
            'tooth_records',
        ];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropConstrainedForeignId('clinic_id');
            });
        }
    }
};