<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Vehicles
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type')->default('sedan'); // sedan, suv, microbus, bike
            $table->string('plate_no')->index();
            $table->timestamps();
        });

        // 2. Parking Spaces
        Schema::create('parking_spaces', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('address');
            $table->string('formatted_address')->nullable();
            $table->string('place_id')->nullable()->index();
            $table->string('area')->index(); // Gulshan, Banani, Dhanmondi, etc.
            $table->decimal('latitude', 10, 7)->index();
            $table->decimal('longitude', 10, 7)->index();
            $table->string('size')->default('standard'); // compact, standard, large
            $table->string('vehicle_type')->default('sedan'); // sedan, suv, bike, all
            $table->decimal('price_per_hour', 8, 2)->default(50.00);
            $table->decimal('price_per_day', 8, 2)->nullable();
            $table->text('rules')->nullable();
            $table->string('status')->default('draft')->index(); // draft, pending, approved, paused, rejected
            $table->decimal('avg_rating', 3, 2)->default(0.00);
            $table->timestamps();
            $table->softDeletes();
        });

        // 3. Parking Photos
        Schema::create('parking_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parking_space_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->timestamps();
        });

        // 4. Schedules (Weekly availability)
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parking_space_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week'); // 0 = Sunday, 1 = Monday, ..., 6 = Saturday
            $table->time('start_time')->default('08:00:00');
            $table->time('end_time')->default('20:00:00');
            $table->timestamps();
            $table->index(['parking_space_id', 'day_of_week']);
        });

        // 5. Blocked Dates
        Schema::create('blocked_dates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parking_space_id')->constrained()->cascadeOnDelete();
            $table->date('date')->index();
            $table->timestamps();
            $table->unique(['parking_space_id', 'date']);
        });

        // 6. Bookings
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('parking_space_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->dateTime('start_at')->index();
            $table->dateTime('end_at')->index();
            $table->string('status')->default('pending')->index(); // pending, confirmed, active, completed, cancelled
            $table->decimal('amount', 10, 2);
            $table->string('code', 32)->unique();
            $table->timestamp('hold_expires_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['parking_space_id', 'start_at', 'end_at']);
        });

        // 7. Payments
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->string('gateway'); // bkash, nagad, sslcommerz, mock
            $table->string('method')->nullable(); // bkash, nagad, card, internet_banking
            $table->string('txn_id')->nullable()->index();
            $table->string('gateway_payment_id')->nullable()->index();
            $table->string('bank_tran_id')->nullable()->index();
            $table->decimal('amount', 10, 2);
            $table->decimal('commission', 10, 2)->default(0.00); // 10% platform cut
            $table->string('currency', 3)->default('BDT');
            $table->string('status')->default('pending')->index(); // pending, paid, failed, cancelled, refunded
            $table->dateTime('paid_at')->nullable();
            $table->json('raw_response')->nullable();
            $table->timestamps();
            $table->unique(['gateway', 'gateway_payment_id']);
        });

        // 8. Payment Events (Audit trail for payment gateway requests/responses)
        Schema::create('payment_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // initiate, callback, ipn, execute, query, refund
            $table->json('payload');
            $table->string('ip')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['payment_id', 'type']);
        });

        // 9. Refunds
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->text('reason')->nullable();
            $table->string('gateway_refund_ref')->nullable()->index();
            $table->string('status')->default('pending')->index(); // pending, processing, refunded, failed
            $table->dateTime('processed_at')->nullable();
            $table->timestamps();
        });

        // 10. Reviews
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('parking_space_id')->constrained()->cascadeOnDelete();
            $table->foreignId('driver_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating'); // 1 to 5
            $table->text('comment')->nullable();
            $table->timestamps();
        });

        // 11. Complaints
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('raised_by')->constrained('users')->cascadeOnDelete();
            $table->text('description');
            $table->string('status')->default('pending')->index(); // pending, under_review, resolved, dismissed
            $table->text('resolution')->nullable();
            $table->timestamps();
        });

        // 12. Verifications (Polymorphic: User or ParkingSpace)
        Schema::create('verifications', function (Blueprint $table) {
            $table->id();
            $table->string('verifiable_type');
            $table->unsignedBigInteger('verifiable_id');
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('documents')->nullable();
            $table->string('status')->default('pending')->index(); // pending, approved, rejected
            $table->text('reason')->nullable();
            $table->timestamps();
            $table->index(['verifiable_type', 'verifiable_id']);
        });

        // 13. Audit Logs
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action')->index();
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('verifications');
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('refunds');
        Schema::dropIfExists('payment_events');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('blocked_dates');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('parking_photos');
        Schema::dropIfExists('parking_spaces');
        Schema::dropIfExists('vehicles');
    }
};
