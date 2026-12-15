<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campuses', function (Blueprint $table) {
            $table->string('subscription_plan', 20)->default('gratis')->after('subscription_ends_at');
        });

        // Pertahankan akses Premium kampus yang sudah berlangganan sebelum migrasi.
        DB::table('campuses')->where('status', 'berlangganan')->update(['subscription_plan' => 'premium']);
    }

    public function down(): void
    {
        Schema::table('campuses', function (Blueprint $table) {
            $table->dropColumn('subscription_plan');
        });
    }
};
