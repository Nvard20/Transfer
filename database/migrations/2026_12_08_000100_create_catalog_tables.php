<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Airports, zones, vehicles, hotels, tours and their prices.
 * Translatable names are JSON: {"hy": "...", "en": "...", "ru": "..."}.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('airports', function (Blueprint $table) {
            $table->id();
            $table->string('code', 8)->unique();
            $table->json('name');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // A zone is a circle: center + radius. The zone of a map point is found by distance.
        Schema::create('zones', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->decimal('lat', 9, 6);
            $table->decimal('lng', 9, 6);
            $table->decimal('radius_km', 6, 2);
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->json('description');
            $table->string('icon', 20)->default('sedan');
            $table->unsignedTinyInteger('passengers');
            $table->unsignedTinyInteger('luggage');
            $table->decimal('factor', 4, 2)->default(1);
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('zone_id')->constrained()->restrictOnDelete();
            $table->string('address');
            $table->unsignedTinyInteger('stars')->default(3);
            $table->boolean('is_partner')->default(false);
            $table->string('phone', 40)->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            // Set for partner users: the hotel they book for
            $table->foreignId('hotel_id')->nullable()->after('phone')->constrained()->nullOnDelete();
        });

        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        // Airport transfer price: airport + zone + vehicle (AMD)
        Schema::create('tariffs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('airport_id')->constrained()->cascadeOnDelete();
            $table->foreignId('zone_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('price');
            $table->timestamps();
            $table->unique(['airport_id', 'zone_id', 'vehicle_id']);
        });

        // Tour price: tour + vehicle (AMD)
        Schema::create('tour_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('price');
            $table->timestamps();
            $table->unique(['tour_id', 'vehicle_id']);
        });

        // Simple key/value settings (e.g. the A → B route tariff)
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->json('value');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('tour_prices');
        Schema::dropIfExists('tariffs');
        Schema::dropIfExists('tours');
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('hotel_id');
        });
        Schema::dropIfExists('hotels');
        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('zones');
        Schema::dropIfExists('airports');
    }
};
