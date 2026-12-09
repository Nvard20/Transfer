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
            $table->string('code', 16)->unique();
            // Who made the booking (customer or partner user)
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('users')->nullOnDelete();

            // Arrival | Departure | Route | Tour
            $table->string('direction', 12);
            $table->foreignId('airport_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('tour_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('hotel_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('zone_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();

            $table->string('address')->nullable();
            $table->decimal('lat', 9, 6)->nullable();
            $table->decimal('lng', 9, 6)->nullable();
            $table->string('to_address')->nullable();
            $table->decimal('to_lat', 9, 6)->nullable();
            $table->decimal('to_lng', 9, 6)->nullable();
            $table->decimal('distance_km', 7, 1)->nullable();

            $table->dateTime('pickup_at')->index();
            $table->string('flight_number', 20)->nullable();
            $table->unsignedTinyInteger('passengers');
            $table->unsignedTinyInteger('luggage')->default(0);
            $table->unsignedInteger('price');

            $table->string('customer_name');
            $table->string('email');
            $table->string('phone', 40);
            $table->text('comment')->nullable();

            // Cash | Card
            $table->string('payment_method', 10);
            // unpaid | pending | paid | refunded
            $table->string('payment_status', 10)->default('unpaid');
            // New | Confirmed | InProgress | Completed | Cancelled
            $table->string('status', 12)->default('New')->index();
            // Website | Partner | Admin
            $table->string('source', 10)->default('Website');

            $table->string('car_plate', 20)->nullable();
            $table->text('internal_note')->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->string('gateway', 20);
            // Our order number sent to the bank (unique per attempt)
            $table->unsignedBigInteger('order_id')->unique();
            // The bank's payment id
            $table->string('gateway_payment_id')->nullable()->index();
            $table->unsignedInteger('amount');
            $table->string('currency', 3)->default('AMD');
            // pending | paid | failed
            $table->string('status', 10)->default('pending');
            $table->json('response')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('bookings');
    }
};
