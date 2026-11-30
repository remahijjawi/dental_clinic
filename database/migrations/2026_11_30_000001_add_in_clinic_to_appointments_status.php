<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement("
            ALTER TABLE appointments
            MODIFY status ENUM(
                'scheduled',
                'in_clinic',
                'completed',
                'cancelled'
            ) NOT NULL DEFAULT 'scheduled'
        ");
    }

    public function down()
    {
        DB::statement("UPDATE appointments SET status = 'scheduled' WHERE status = 'in_clinic'");

        DB::statement("
            ALTER TABLE appointments
            MODIFY status ENUM(
                'scheduled',
                'completed',
                'cancelled'
            ) NOT NULL DEFAULT 'scheduled'
        ");
    }
};
