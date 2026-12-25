<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'otp_code')) {
                $table->string('otp_code', 10)->nullable()->after('remember_token');
            }
            if (! Schema::hasColumn('users', 'otp_sent_at')) {
                $table->timestamp('otp_sent_at')->nullable()->after('otp_code');
            }
            if (! Schema::hasColumn('users', 'otp_attempts')) {
                $table->unsignedTinyInteger('otp_attempts')->default(0)->after('otp_sent_at');
            }
            if (! Schema::hasColumn('users', 'otp_locked_until')) {
                $table->timestamp('otp_locked_until')->nullable()->after('otp_attempts');
            }
        });

        Schema::table('mobile_stylists', function (Blueprint $table) {
            if (! Schema::hasColumn('mobile_stylists', 'pro_plan')) {
                $table->string('pro_plan', 40)->nullable()->after('status');
            }
            if (! Schema::hasColumn('mobile_stylists', 'pro_started_at')) {
                $table->timestamp('pro_started_at')->nullable()->after('pro_plan');
            }
            if (! Schema::hasColumn('mobile_stylists', 'pro_expires_at')) {
                $table->timestamp('pro_expires_at')->nullable()->index()->after('pro_started_at');
            }
            if (! Schema::hasColumn('mobile_stylists', 'pro_last_payment_ref')) {
                $table->string('pro_last_payment_ref', 80)->nullable()->after('pro_expires_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter([
                Schema::hasColumn('users', 'otp_code') ? 'otp_code' : null,
                Schema::hasColumn('users', 'otp_sent_at') ? 'otp_sent_at' : null,
                Schema::hasColumn('users', 'otp_attempts') ? 'otp_attempts' : null,
                Schema::hasColumn('users', 'otp_locked_until') ? 'otp_locked_until' : null,
            ]);
            if ($cols) {
                $table->dropColumn(array_values($cols));
            }
        });

        Schema::table('mobile_stylists', function (Blueprint $table) {
            $cols = array_filter([
                Schema::hasColumn('mobile_stylists', 'pro_plan') ? 'pro_plan' : null,
                Schema::hasColumn('mobile_stylists', 'pro_started_at') ? 'pro_started_at' : null,
                Schema::hasColumn('mobile_stylists', 'pro_expires_at') ? 'pro_expires_at' : null,
                Schema::hasColumn('mobile_stylists', 'pro_last_payment_ref') ? 'pro_last_payment_ref' : null,
            ]);
            if ($cols) {
                $table->dropColumn(array_values($cols));
            }
        });
    }
};
