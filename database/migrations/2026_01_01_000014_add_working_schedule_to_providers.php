<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salons', function (Blueprint $table) {
            if (! Schema::hasColumn('salons', 'working_schedule')) {
                $table->json('working_schedule')->nullable()->after('opening_hours');
            }
        });

        Schema::table('mobile_stylists', function (Blueprint $table) {
            if (! Schema::hasColumn('mobile_stylists', 'working_schedule')) {
                $table->json('working_schedule')->nullable()->after('is_available');
            }
        });
    }

    public function down(): void
    {
        Schema::table('salons', function (Blueprint $table) {
            if (Schema::hasColumn('salons', 'working_schedule')) {
                $table->dropColumn('working_schedule');
            }
        });

        Schema::table('mobile_stylists', function (Blueprint $table) {
            if (Schema::hasColumn('mobile_stylists', 'working_schedule')) {
                $table->dropColumn('working_schedule');
            }
        });
    }
};
