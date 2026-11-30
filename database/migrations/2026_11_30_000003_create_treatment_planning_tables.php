<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Clinic catalog: procedures (e.g. Implant) and their default steps.
        Schema::create('procedures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_id')->constrained('clinics')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['clinic_id', 'is_active']);
        });

        Schema::create('procedure_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('procedure_id')->constrained('procedures')->cascadeOnDelete();
            $table->string('name');
            $table->decimal('price', 12, 2)->nullable(); // null = step has no price
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Patient treatment plan: one item per tooth + procedure.
        Schema::create('treatment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_id')->constrained('clinics')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->unsignedTinyInteger('tooth_number')->nullable(); // null = whole mouth
            $table->foreignId('procedure_id')->nullable()->constrained('procedures')->nullOnDelete();
            $table->string('procedure_name'); // snapshot, survives catalog edits
            $table->unsignedInteger('plan_order')->default(0);
            $table->enum('status', ['planned', 'in_progress', 'completed'])->default('planned');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['clinic_id', 'patient_id', 'plan_order']);
        });

        // Snapshot of the steps for that patient's item, with done/paid ticks.
        Schema::create('treatment_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('treatment_item_id')->constrained('treatment_items')->cascadeOnDelete();
            $table->string('name');
            $table->decimal('price', 12, 2)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_done')->default(false);
            $table->timestamp('done_at')->nullable();
            $table->foreignId('done_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_paid')->default(false);
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('treatment_steps');
        Schema::dropIfExists('treatment_items');
        Schema::dropIfExists('procedure_steps');
        Schema::dropIfExists('procedures');
    }
};
