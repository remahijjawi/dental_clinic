<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tools', function (Blueprint $table) {
            $table->id();

            $table->foreignId('clinic_id')
                ->constrained('clinics')
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('image')->nullable();

            $table->date('purchase_date');
            $table->date('expiry_date')->nullable();

            $table->decimal('price', 10, 2);
            $table->unsignedInteger('quantity')->default(0);
            $table->unsignedInteger('low_stock_threshold')->default(2);

            $table->timestamps();

            $table->index(['clinic_id', 'quantity']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('tools');
    }
};