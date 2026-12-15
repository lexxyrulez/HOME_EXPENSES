<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A null member means the record belongs to the whole family.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('member_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
        });

        DB::table('transactions')->where('type', 'income')->update(['member_id' => DB::raw('user_id')]);
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('member_id');
        });
    }
};
