<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('client_models')) {
            return;
        }

        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE `client_models` MODIFY `code` VARCHAR(255) NULL');
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE client_models ALTER COLUMN code DROP NOT NULL');
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('client_models')) {
            return;
        }

        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::table('client_models')
                ->whereNull('code')
                ->update(['code' => DB::raw("CONCAT('TMP', LPAD(id, 6, '0'))")]);

            DB::statement('ALTER TABLE `client_models` MODIFY `code` VARCHAR(255) NOT NULL');
        } elseif ($driver === 'pgsql') {
            DB::table('client_models')
                ->whereNull('code')
                ->update(['code' => DB::raw("'TMP' || LPAD(id::text, 6, '0')")]);

            DB::statement('ALTER TABLE client_models ALTER COLUMN code SET NOT NULL');
        }
    }
};
