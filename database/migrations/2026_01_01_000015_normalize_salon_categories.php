<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('salons', 'category')) {
            Schema::table('salons', function (Blueprint $table) {
                $table->string('category', 30)->default('unisex')->index()->after('name_fa');
            });
        }

        DB::table('salons')->where('category', 'womens_salon')->update(['category' => 'women']);
        DB::table('salons')->where('category', 'mens_barbershop')->update(['category' => 'men']);
        DB::table('salons')
            ->whereNull('category')
            ->orWhereNotIn('category', ['women', 'men', 'unisex'])
            ->update(['category' => 'unisex']);
    }

    public function down(): void
    {
        DB::table('salons')->where('category', 'women')->update(['category' => 'womens_salon']);
        DB::table('salons')->where('category', 'men')->update(['category' => 'mens_barbershop']);
    }
};
