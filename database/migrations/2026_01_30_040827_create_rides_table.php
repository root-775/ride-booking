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
        Schema::create('rides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('passenger_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->index();

            $table->foreignId('driver_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->index();

            $table->foreignId('claimed_by_driver_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->index();

            $table->decimal('pickup_lat', 10, 7);
            $table->decimal('pickup_lng', 10, 7);
            $table->decimal('dest_lat', 10, 7);
            $table->decimal('dest_lng', 10, 7);

            $table->string('status', 20)->default('PENDING')->index();

            $table->timestamp('claimed_at')->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->timestamp('passenger_completed_at')->nullable();
            $table->timestamp('driver_completed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            
            $table->index(['status', 'created_at']);
            $table->index(['status', 'pickup_lat', 'pickup_lng']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rides');
    }
};
