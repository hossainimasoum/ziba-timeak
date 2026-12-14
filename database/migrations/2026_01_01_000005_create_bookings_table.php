<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 32)->unique();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->morphs('bookable');
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->dateTime('appointment_at')->index();
            $table->text('customer_address')->nullable();
            $table->text('customer_notes')->nullable();
            $table->decimal('total_price', 12, 2);
            $table->decimal('deposit_amount', 12, 2)->default(0);
            $table->string('deposit_reference', 120)->nullable();
            $table->text('deposit_receipt_note')->nullable();
            $table->string('deposit_receipt_path')->nullable();
            $table->timestamp('deposit_submitted_at')->nullable();
            $table->string('status', 30)->default('pending_deposit')->index();
            $table->text('provider_note')->nullable();
            $table->string('cancelled_by', 30)->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
