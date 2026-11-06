<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tooth_records', function (Blueprint $table) {
            $table->string('treatment_status')->nullable();
        });
    }

    public function down()
    {
        Schema::table('tooth_records', function (Blueprint $table) {
            $table->dropColumn('treatment_status');
        });
    }
};