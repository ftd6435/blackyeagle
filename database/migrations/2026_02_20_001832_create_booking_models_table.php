<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('booking_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('client_models')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('product_models')->onDelete('cascade');
            $table->date('booking_date');
            $table->integer('quantity');
            $table->decimal('price', 15, 2);
            $table->decimal('total_amount', 15, 2);
            $table->enum('payment_status', ['pending', 'partial', 'completed'])->default('pending');
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_models');
    }
};
