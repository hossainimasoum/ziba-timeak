<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('name_en');
            $table->string('name_fa');
            $table->string('category', 30)->default('unisex')->index(); // mens_barbershop, womens_salon, unisex
            $table->string('city_en', 100)->index();
            $table->string('city_fa', 100);
            $table->string('address_en');
            $table->string('address_fa');
            $table->string('phone', 30);
            $table->text('description_en')->nullable();
            $table->text('description_fa')->nullable();
            $table->string('opening_hours')->default('09:00 - 21:00');
            $table->text('deposit_card_info')->nullable();
            $table->string('status', 20)->default('pending')->index(); // pending, approved, rejected
            $table->text('admin_note')->nullable();
            $table->string('cover_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salons');
    }
};
