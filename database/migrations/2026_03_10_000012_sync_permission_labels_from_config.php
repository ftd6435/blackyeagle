<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('permissions')) {
            return;
        }

        $now = now();

        $rows = [];

        foreach (config('access.route_permissions', []) as $route => $label) {
            $rows['route.' . $route] = $label;
        }

        foreach (config('access.action_permissions', []) as $action => $label) {
            $rows['action.' . $action] = $label;
        }

        foreach ($rows as $key => $label) {
            DB::table('permissions')->updateOrInsert(
                ['key' => $key],
                ['label' => $label, 'updated_at' => $now, 'created_at' => $now]
            );
        }
    }

    public function down(): void
    {
        // No-op: labels are safe to keep.
    }
};

