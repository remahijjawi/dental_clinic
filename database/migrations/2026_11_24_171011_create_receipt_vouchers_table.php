
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('receipt_vouchers', function (Blueprint $table) {
            $table->id();

            // Clinic information
            $table->unsignedBigInteger('clinic_id');

            // Receipt information
            $table->string('receipt_number');
            $table->string('person_name');
            $table->decimal('amount', 12, 2);
            $table->enum('payment_method', [
                'cash',
                'card',
                'bank_transfer',
                'cliq',
            ]);
            $table->date('receipt_date');

            $table->timestamps();

            // Each clinic has its own receipt numbering
            $table->unique(['clinic_id', 'receipt_number']);

            // Improve filtering by clinic and date
            $table->index(['clinic_id', 'receipt_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('receipt_vouchers');
    }
};
