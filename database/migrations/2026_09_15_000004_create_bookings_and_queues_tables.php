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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique()->index(); // WF-20260915-0001
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
            $table->foreignId('service_id')->nullable()->constrained('services')->onDelete('set null');
            $table->foreignId('package_id')->nullable()->constrained('service_packages')->onDelete('set null');
            $table->date('booking_date')->index();
            $table->time('booking_time');
            $table->unsignedInteger('estimated_duration_minutes')->default(45);
            $table->decimal('estimated_price', 10, 2)->default(0);
            $table->enum('status', [
                'BOOKED',
                'CONFIRMED',
                'WAITING',
                'CALLED',
                'WASHING',
                'FINISHING',
                'COMPLETED',
                'PAID',
                'CANCELLED'
            ])->default('BOOKED')->index();
            $table->text('notes')->nullable();
            $table->text('cancelled_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });

        Schema::create('booking_addons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignId('addon_id')->constrained('service_addons')->onDelete('restrict');
            $table->decimal('price', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->string('queue_number')->index(); // A001, M001
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
            $table->date('queue_date')->index();
            $table->boolean('is_priority')->default(false)->index();
            $table->enum('status', [
                'WAITING',
                'CALLED',
                'WASHING',
                'FINISHING',
                'COMPLETED',
                'CANCELLED'
            ])->default('WAITING')->index();
            $table->timestamp('called_at')->nullable();
            $table->timestamps();
        });

        Schema::create('wash_processes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('queue_id')->constrained('queues')->onDelete('cascade');
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignId('washer_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('status', ['WAITING', 'WASHING', 'FINISHING', 'COMPLETED'])->default('WAITING')->index();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finishing_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wash_processes');
        Schema::dropIfExists('queues');
        Schema::dropIfExists('booking_addons');
        Schema::dropIfExists('bookings');
    }
};
