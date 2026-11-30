<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Jordan e-invoicing (JoFotara) submission state
            $table->string('jofotara_status')->nullable()->after('notes'); // submitted | failed
            $table->uuid('jofotara_uuid')->nullable()->after('jofotara_status');
            $table->longText('jofotara_qr')->nullable()->after('jofotara_uuid');
            $table->text('jofotara_error')->nullable()->after('jofotara_qr');
            $table->timestamp('jofotara_submitted_at')->nullable()->after('jofotara_error');
        });
    }

    public function down()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'jofotara_status',
                'jofotara_uuid',
                'jofotara_qr',
                'jofotara_error',
                'jofotara_submitted_at',
            ]);
        });
    }
};
