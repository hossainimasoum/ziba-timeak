<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salons', function (Blueprint $table) {
            if (! Schema::hasColumn('salons', 'trial_ends_at')) {
                $table->timestamp('trial_ends_at')->nullable()->after('cover_image');
            }
            if (! Schema::hasColumn('salons', 'pro_plan')) {
                $table->string('pro_plan', 40)->nullable()->after('trial_ends_at');
            }
            if (! Schema::hasColumn('salons', 'pro_started_at')) {
                $table->timestamp('pro_started_at')->nullable()->after('pro_plan');
            }
            if (! Schema::hasColumn('salons', 'pro_expires_at')) {
                $table->timestamp('pro_expires_at')->nullable()->index()->after('pro_started_at');
            }
            if (! Schema::hasColumn('salons', 'pro_last_payment_ref')) {
                $table->string('pro_last_payment_ref', 80)->nullable()->after('pro_expires_at');
            }
        });

        // Grant existing salons a 1-month (30-day) unlimited trial from creation / activation
        DB::table('salons')
            ->whereNull('trial_ends_at')
            ->update(['trial_ends_at' => now()->addDays(30)]);
    }

    public function down(): void
    {
        Schema::table('salons', function (Blueprint $table) {
            $cols = array_filter([
                Schema::hasColumn('salons', 'trial_ends_at') ? 'trial_ends_at' : null,
                Schema::hasColumn('salons', 'pro_plan') ? 'pro_plan' : null,
                Schema::hasColumn('salons', 'pro_started_at') ? 'pro_started_at' : null,
                Schema::hasColumn('salons', 'pro_expires_at') ? 'pro_expires_at' : null,
                Schema::hasColumn('salons', 'pro_last_payment_ref') ? 'pro_last_payment_ref' : null,
            ]);
            if ($cols) {
                $table->dropColumn(array_values($cols));
            }
        });
    }
};
