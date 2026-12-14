<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobile_stylists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('display_name_en');
            $table->string('display_name_fa');
            $table->string('specialty', 30)->default('unisex')->index(); // mens_barber, womens_stylist, unisex
            $table->string('city_en', 100)->index();
            $table->string('city_fa', 100);
            $table->text('coverage_areas_en');
            $table->text('coverage_areas_fa');
            $table->unsignedInteger('max_radius_km')->default(15);
            $table->decimal('travel_fee', 12, 2)->default(0);
            $table->string('phone', 30);
            $table->text('bio_en')->nullable();
            $table->text('bio_fa')->nullable();
            $table->text('deposit_card_info')->nullable();
            $table->boolean('is_available')->default(true)->index();
            $table->string('status', 20)->default('pending')->index(); // pending, approved, rejected
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobile_stylists');
    }
};
