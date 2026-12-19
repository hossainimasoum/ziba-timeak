<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_waitlist', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->morphs('bookable');
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->dateTime('appointment_at')->index();
            $table->text('customer_address')->nullable();
            $table->text('customer_notes')->nullable();
            $table->string('status', 30)->default('waiting')->index(); // waiting, offered, expired, converted, cancelled
            $table->timestamp('offered_at')->nullable();
            $table->timestamp('offer_expires_at')->nullable()->index();
            $table->foreignId('converted_booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->timestamps();

            $table->index(['bookable_type', 'bookable_id', 'appointment_at', 'status'], 'waitlist_slot_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_waitlist');
    }
};
