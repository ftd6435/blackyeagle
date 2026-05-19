<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_models', function (Blueprint $table) {
            $table->boolean('is_old_payment')->default(false)->after('payment_method');
            $table->string('paid_where')->nullable()->after('is_old_payment');
        });
    }

    public function down(): void
    {
        Schema::table('payment_models', function (Blueprint $table) {
            $table->dropColumn(['is_old_payment', 'paid_where']);
        });
    }
};

