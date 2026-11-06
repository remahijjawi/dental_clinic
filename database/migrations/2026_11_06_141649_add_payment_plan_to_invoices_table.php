
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->enum('payment_type', [
                'full',
                'installments',
            ])->default('full')->after('balance');

            $table->unsignedInteger('installments_count')
                ->nullable()
                ->after('payment_type');
        });
    }

    public function down()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'payment_type',
                'installments_count',
            ]);
        });
    }
};
