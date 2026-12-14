<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('role', 30)->default('customer')->index()->after('phone');
            $table->string('preferred_locale', 5)->default('en')->after('role');
            $table->boolean('is_active')->default(true)->index()->after('preferred_locale');
            $table->string('city', 100)->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'role', 'preferred_locale', 'is_active', 'city']);
        });
    }
};
