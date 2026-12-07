<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type')->default('REGULER'); // REGULER, PREMIUM, SUPER_CLEAN, MOTOR, TAMBAHAN
            $table->decimal('base_price', 10, 2)->default(0);
            $table->unsignedInteger('estimated_duration_minutes')->default(45);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('service_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. Paket Reguler, Paket Premium, Paket Super Clean
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('target_vehicle_desc')->nullable(); // e.g. "Kecil - Medium", "Besar - VIP"
            $table->decimal('price_small_medium', 10, 2)->default(0);
            $table->decimal('price_large_vip', 10, 2)->default(0);
            $table->unsignedInteger('estimated_duration_minutes')->default(45);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('service_package_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('service_packages')->onDelete('cascade');
            $table->string('item_name'); // e.g. "Cuci Body", "Vacuum Interior", "Lap Dashboard", "Semir Ban"
            $table->timestamps();
        });

        Schema::create('service_addons', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. Semir Ban Premium, Semir Dashboard Premium, Polish Waxing, dll.
            $table->decimal('price', 10, 2)->default(0);
            $table->unsignedInteger('estimated_duration_minutes')->default(15);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_addons');
        Schema::dropIfExists('service_package_items');
        Schema::dropIfExists('service_packages');
        Schema::dropIfExists('services');
    }
};
