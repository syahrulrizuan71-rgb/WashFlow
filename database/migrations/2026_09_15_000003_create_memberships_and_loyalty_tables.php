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
        Schema::create('membership_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Member Hemat, Member Super Hemat, Member Sultan
            $table->string('slug')->unique();
            $table->decimal('price', 10, 2)->default(0);
            $table->unsignedInteger('total_quota')->default(5);
            $table->unsignedInteger('bonus_quota')->default(0);
            $table->unsignedInteger('duration_months')->default(3);
            $table->decimal('surcharge_large_vehicle', 10, 2)->default(0); // e.g. +50.000 or +100.000 for Large MPV/SUV
            $table->boolean('is_priority_queue')->default(false); // Sultan gets priority queue
            $table->string('allowed_vehicle_types')->default('ALL'); // City Car / MPV or Large MPV / SUV
            $table->text('benefits_description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('customer_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('plan_id')->constrained('membership_plans')->onDelete('restrict');
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->onDelete('set null');
            $table->date('start_date');
            $table->date('expiry_date')->index();
            $table->unsignedInteger('total_quota');
            $table->unsignedInteger('used_quota')->default(0);
            $table->unsignedInteger('remaining_quota');
            $table->enum('status', ['ACTIVE', 'EXPIRED', 'USED_UP'])->default('ACTIVE')->index();
            $table->timestamps();
        });

        Schema::create('membership_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_membership_id')->constrained('customer_memberships')->onDelete('cascade');
            $table->unsignedBigInteger('transaction_id')->nullable()->index();
            $table->string('service_name')->nullable();
            $table->unsignedInteger('quota_before');
            $table->unsignedInteger('quota_after');
            $table->text('notes')->nullable();
            $table->timestamp('used_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('customer_loyalties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->unique()->constrained('customers')->onDelete('cascade');
            $table->unsignedInteger('total_paid_washes')->default(0);
            $table->unsignedInteger('current_stamps')->default(0); // Progress towards 5 or 10
            $table->unsignedInteger('total_rewards_earned')->default(0);
            $table->timestamps();
        });

        Schema::create('loyalty_rewards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_loyalty_id')->constrained('customer_loyalties')->onDelete('cascade');
            $table->string('reward_code')->unique()->index(); // e.g. RWD-202609-XXXX
            $table->string('title')->default('Gratis 1x Cuci Reguler');
            $table->decimal('reward_value', 10, 2)->default(50000);
            $table->enum('status', ['AVAILABLE', 'CLAIMED', 'EXPIRED'])->default('AVAILABLE')->index();
            $table->timestamp('claimed_at')->nullable();
            $table->unsignedBigInteger('transaction_id')->nullable()->index();
            $table->date('expiry_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loyalty_rewards');
        Schema::dropIfExists('customer_loyalties');
        Schema::dropIfExists('membership_usages');
        Schema::dropIfExists('customer_memberships');
        Schema::dropIfExists('membership_plans');
    }
};
