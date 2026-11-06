
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('laboratories', function (Blueprint $table) {
            $table->id();

            // Clinic Relationship
            $table->foreignId('clinic_id')
                ->constrained()
                ->cascadeOnDelete();

            // Laboratory Information
            $table->string('name');
            $table->string('contact_person')->nullable();

            // Contact Information
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->string('website')->nullable();

            // Location
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('location_url')->nullable();

            // Additional Information
            $table->text('notes')->nullable();

            // Status
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['clinic_id', 'is_active']);
            $table->index(['clinic_id', 'name']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('laboratories');
    }
};
