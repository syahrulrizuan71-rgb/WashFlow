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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique()->index(); // WF-INV-20260915-0001
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->onDelete('set null');
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
            $table->foreignId('cashier_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('customer_membership_id')->nullable()->constrained('customer_memberships')->onDelete('set null');
            $table->foreignId('loyalty_reward_id')->nullable()->constrained('loyalty_rewards')->onDelete('set null');
            $table->decimal('subtotal_service', 10, 2)->default(0);
            $table->decimal('subtotal_addons', 10, 2)->default(0);
            $table->decimal('vehicle_surcharge', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('reward_deduction', 10, 2)->default(0);
            $table->decimal('grand_total', 10, 2)->default(0);
            $table->enum('payment_status', ['UNPAID', 'PAID', 'REFUNDED'])->default('UNPAID')->index();
            $table->enum('payment_method', ['CASH', 'QRIS', 'TRANSFER'])->default('CASH');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->enum('item_type', ['SERVICE', 'PACKAGE', 'ADDON', 'MEMBERSHIP'])->default('SERVICE');
            $table->string('item_name');
            $table->decimal('price', 10, 2)->default(0);
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->enum('payment_method', ['CASH', 'QRIS', 'TRANSFER'])->default('CASH');
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->decimal('change_amount', 10, 2)->default(0);
            $table->string('reference_number')->nullable();
            $table->timestamp('paid_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('transaction_items');
        Schema::dropIfExists('transactions');
    }
};
