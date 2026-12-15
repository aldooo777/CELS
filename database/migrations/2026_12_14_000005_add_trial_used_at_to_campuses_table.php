<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campuses', function (Blueprint $table) {
            $table->timestamp('trial_used_at')->nullable()->after('trial_ends_at');
        });

        // Kampus yang sudah pernah mendapat trial sebelum migrasi dianggap telah memakai hak trial.
        DB::table('campuses')->whereNotNull('trial_ends_at')->update(['trial_used_at' => DB::raw('trial_ends_at')]);
    }

    public function down(): void
    {
        Schema::table('campuses', function (Blueprint $table) {
            $table->dropColumn('trial_used_at');
        });
    }
};
