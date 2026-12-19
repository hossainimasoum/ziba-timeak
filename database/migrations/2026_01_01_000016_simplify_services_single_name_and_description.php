<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (! Schema::hasColumn('services', 'name')) {
                $table->string('name', 150)->nullable()->after('serviceable_id');
            }
            if (! Schema::hasColumn('services', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
        });

        // Backfill existing rows: prefer Persian name/description, fall back to English
        $rows = DB::table('services')->select('id', 'name', 'description', 'name_fa', 'name_en', 'description_fa', 'description_en')->get();
        foreach ($rows as $row) {
            $resolvedName = trim((string) ($row->name ?? ''));
            if ($resolvedName === '') {
                $fa = trim((string) ($row->name_fa ?? ''));
                $en = trim((string) ($row->name_en ?? ''));
                $resolvedName = $fa !== '' ? $fa : $en;
            }

            $resolvedDesc = trim((string) ($row->description ?? ''));
            if ($resolvedDesc === '') {
                $dfa = trim((string) ($row->description_fa ?? ''));
                $den = trim((string) ($row->description_en ?? ''));
                $resolvedDesc = $dfa !== '' ? $dfa : ($den !== '' ? $den : null);
            }

            DB::table('services')->where('id', $row->id)->update([
                'name' => $resolvedName,
                'description' => $resolvedDesc,
            ]);
        }

        // Allow legacy dual-language columns to be nullable when inserting with single name/description
        Schema::table('services', function (Blueprint $table) {
            $table->string('name_en')->nullable()->change();
            $table->string('name_fa')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (Schema::hasColumn('services', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('services', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};
