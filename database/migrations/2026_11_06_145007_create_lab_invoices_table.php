
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('lab_invoices', function (Blueprint $table) {
            $table->id();

            // Clinic Relationship
            $table->foreignId('clinic_id')
                ->constrained()
                ->cascadeOnDelete();

            // Laboratory Order Relationship
            $table->foreignId('lab_order_id')
                ->constrained('lab_orders')
                ->restrictOnDelete();

            // Invoice Information
            $table->string('invoice_number');
            $table->date('issue_date');
            $table->date('due_date')->nullable();

            // Financial Information
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('balance', 12, 2)->default(0);

            // Payment Plan
            $table->enum('payment_type', [
                'full',
                'installments',
            ])->default('full');

            $table->unsignedInteger('installments_count')->nullable();

            // Invoice Status
            $table->enum('status', [
                'unpaid',
                'partially_paid',
                'paid',
                'cancelled',
            ])->default('unpaid');

            // Notes
            $table->text('notes')->nullable();

            $table->timestamps();

            // Indexes and Constraints
            $table->unique(['clinic_id', 'invoice_number']);
            $table->unique(['clinic_id', 'lab_order_id']);
            $table->index(['clinic_id', 'status']);
            $table->index(['clinic_id', 'issue_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('lab_invoices');
    }
};
