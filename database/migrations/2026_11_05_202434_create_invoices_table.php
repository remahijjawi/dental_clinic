
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            // Clinic and patient
            $table->foreignId('clinic_id')
                ->constrained('clinics')
                ->cascadeOnDelete();

            $table->foreignId('patient_id')
                ->constrained('patients')
                ->restrictOnDelete();

            // Invoice information
            $table->string('invoice_number');
            $table->date('issue_date');
            $table->date('due_date')->nullable();

            // Financial details
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('tax', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('balance', 12, 2)->default(0);

            // Invoice status
            $table->enum('status', [
                'unpaid',
                'partially_paid',
                'paid',
                'cancelled',
            ])->default('unpaid');

            $table->text('notes')->nullable();

            $table->timestamps();

            // Unique invoice number within each clinic
            $table->unique(
                ['clinic_id', 'invoice_number'],
                'invoices_clinic_number_unique'
            );

            $table->index(['clinic_id', 'status']);
            $table->index(['clinic_id', 'patient_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('invoices');
    }
};
