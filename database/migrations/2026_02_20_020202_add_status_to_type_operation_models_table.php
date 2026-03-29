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
        Schema::table('type_operation_models', function (Blueprint $table) {
            $table->boolean('status')->default(true)->after('description'); // true = active, false = inactive
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('type_operation_models', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
