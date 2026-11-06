
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('lab_payments', function (Blueprint $table) {
            $table->id();

            // Clinic Relationship
            $table->foreignId('clinic_id')
                ->constrained()
                ->cascadeOnDelete();

            // Laboratory Invoice Relationship
            $table->foreignId('lab_invoice_id')
                ->constrained('lab_invoices')
                ->restrictOnDelete();

            // Payment Information
            $table->string('payment_number');
            $table->decimal('amount', 12, 2);
            $table->date('payment_date');

            // Payment Method
            $table->enum('payment_method', [
                'cash',
                'card',
                'bank_transfer',
                'cliq',
            ]);

            $table->string('reference_number')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            // Indexes and Constraints
            $table->unique(['clinic_id', 'payment_number']);
            $table->index(['clinic_id', 'lab_invoice_id']);
            $table->index(['clinic_id', 'payment_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('lab_payments');
    }
};
