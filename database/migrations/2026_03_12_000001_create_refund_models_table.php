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
        Schema::create('refund_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('client_models')->onDelete('cascade');
            $table->foreignId('booking_id')->constrained('booking_models')->onDelete('cascade');
            $table->foreignId('payment_id')->nullable()->constrained('payment_models')->nullOnDelete();
            $table->decimal('amount_refunded', 15, 2);
            $table->date('refund_date');
            $table->enum('refund_method', ['cash', 'mobile_money', 'bank_transfer', 'other'])->default('cash');
            $table->text('reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index(['booking_id', 'refund_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refund_models');
    }
};
