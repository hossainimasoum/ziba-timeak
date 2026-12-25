<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('provider_photos', function (Blueprint $table) {
            if (! Schema::hasColumn('provider_photos', 'description')) {
                $table->text('description')->nullable()->after('caption_fa');
            }
        });
    }

    public function down(): void
    {
        Schema::table('provider_photos', function (Blueprint $table) {
            if (Schema::hasColumn('provider_photos', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};
