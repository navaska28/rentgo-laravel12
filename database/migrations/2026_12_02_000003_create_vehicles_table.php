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
        Schema::create('vehicles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('vehicle_category_id')->constrained('vehicle_categories')->cascadeOnDelete();
            $table->string('brand', 100);
            $table->string('model', 100);
            $table->string('plate_number', 20)->unique();
            $table->unsignedSmallInteger('year');
            $table->enum('transmission', ['matic', 'manual'])->default('matic');
            $table->enum('fuel_type', ['bensin', 'diesel', 'hybrid', 'listrik'])->default('bensin');
            $table->unsignedTinyInteger('seat_capacity')->default(4);
            $table->decimal('daily_rate', 12, 2);
            $table->decimal('late_fee_per_hour', 12, 2)->default(50000);
            $table->enum('status', ['available', 'rented', 'maintenance'])->default('available');
            $table->string('image_url')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
