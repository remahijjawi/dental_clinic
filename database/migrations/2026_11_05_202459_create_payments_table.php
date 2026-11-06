
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Clinic and invoice
            $table->foreignId('clinic_id')
                ->constrained('clinics')
                ->cascadeOnDelete();

            $table->foreignId('invoice_id')
                ->constrained('invoices')
                ->restrictOnDelete();

            // Payment details
            $table->string('payment_number');
            $table->decimal('amount', 12, 2);

            $table->date('payment_date');

            $table->enum('payment_method', [
                'cash',
                'card',
                'bank_transfer',
                'other',
            ]);

            $table->string('reference_number')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            // Unique payment number within each clinic
            $table->unique(
                ['clinic_id', 'payment_number'],
                'payments_clinic_number_unique'
            );

            $table->index(['clinic_id', 'invoice_id']);
            $table->index(['clinic_id', 'payment_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
};
