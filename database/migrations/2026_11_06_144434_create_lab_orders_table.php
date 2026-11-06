
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('lab_orders', function (Blueprint $table) {
            $table->id();

            // Clinic Relationship
            $table->foreignId('clinic_id')
                ->constrained()
                ->cascadeOnDelete();

            // Patient Relationship
            $table->foreignId('patient_id')
                ->constrained()
                ->restrictOnDelete();

            // Laboratory Relationship
            $table->foreignId('laboratory_id')
                ->constrained('laboratories')
                ->restrictOnDelete();

            // Order Information
            $table->string('order_number');
            $table->string('work_type');

            // Dates
            $table->date('order_date');
            $table->date('expected_delivery_date')->nullable();
            $table->date('received_date')->nullable();

            // Price
            $table->decimal('price', 12, 2)->default(0);

            // Order Status
            $table->enum('status', [
                'new',
                'in_progress',
                'ready',
                'received',
            ])->default('new');

            // Notes
            $table->text('notes')->nullable();

            $table->timestamps();

            // Indexes
            $table->unique(['clinic_id', 'order_number']);
            $table->index(['clinic_id', 'status']);
            $table->index(['clinic_id', 'order_date']);
            $table->index(['clinic_id', 'patient_id']);
            $table->index(['clinic_id', 'laboratory_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('lab_orders');
    }
};
