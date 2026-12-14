<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->morphs('serviceable');
            $table->string('name_en');
            $table->string('name_fa');
            $table->text('description_en')->nullable();
            $table->text('description_fa')->nullable();
            $table->unsignedInteger('duration_minutes')->default(45);
            $table->decimal('price', 12, 2);
            $table->decimal('deposit_amount', 12, 2)->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
