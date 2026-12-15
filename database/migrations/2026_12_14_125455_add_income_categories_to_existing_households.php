<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('households')->select('id')->lazyById() as $household) {
            foreach (['Salary', 'Business', 'Other income'] as $name) {
                DB::table('categories')->insertOrIgnore([
                    'household_id' => $household->id,
                    'type' => 'income',
                    'name' => $name,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Preserve household categories and records that may now reference them.
    }
};
