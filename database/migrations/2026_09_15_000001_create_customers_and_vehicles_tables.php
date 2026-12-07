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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('name');
            $table->string('phone')->index();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->unsignedInteger('total_visits')->default(0);
            $table->decimal('total_spent', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('vehicle_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., Motor Bebek, Motor Besar, City Car, MPV, Large MPV, SUV
            $table->enum('type', ['MOTOR', 'MOBIL'])->default('MOBIL');
            $table->decimal('surcharge_amount', 10, 2)->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('vehicle_categories')->onDelete('restrict');
            $table->string('plate_number')->unique()->index(); // e.g., B 1234 WFL
            $table->string('brand')->nullable(); // e.g., Toyota, Honda
            $table->string('model')->nullable(); // e.g., Brio, Fortuner, Beat
            $table->string('color')->nullable();
            $table->year('year')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('vehicle_categories');
        Schema::dropIfExists('customers');
    }
};
