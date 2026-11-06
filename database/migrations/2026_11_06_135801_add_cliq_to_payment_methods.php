<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement("
            ALTER TABLE payments
            MODIFY payment_method ENUM(
                'cash',
                'card',
                'bank_transfer',
                'cliq',
                'other'
            ) NOT NULL
        ");
    }

    public function down()
    {
        DB::statement("
            ALTER TABLE payments
            MODIFY payment_method ENUM(
                'cash',
                'card',
                'bank_transfer',
                'other'
            ) NOT NULL
        ");
    }
};