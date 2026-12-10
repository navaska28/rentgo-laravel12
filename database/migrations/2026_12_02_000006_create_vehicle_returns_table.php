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
        Schema::create('vehicle_returns', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('rental_id')->unique()->constrained('rentals')->cascadeOnDelete();
            $table->foreignId('inspected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('returned_at');
            $table->unsignedInteger('late_days')->default(0);
            $table->unsignedInteger('late_hours')->default(0);
            $table->enum('body_condition', ['clean', 'scratched', 'damaged'])->default('clean');
            $table->enum('tire_condition', ['normal', 'damaged'])->default('normal');
            $table->enum('interior_condition', ['clean', 'dirty'])->default('clean');
            $table->unsignedTinyInteger('fuel_level')->default(100);
            $table->unsignedInteger('odometer_end')->nullable();
            $table->decimal('late_fee', 12, 2)->default(0);
            $table->decimal('damage_fee', 12, 2)->default(0);
            $table->decimal('fuel_fee', 12, 2)->default(0);
            $table->decimal('total_penalty', 12, 2)->default(0);
            $table->decimal('deposit_refunded', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_returns');
    }
};
