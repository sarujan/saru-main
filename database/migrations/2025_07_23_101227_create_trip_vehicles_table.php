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
        Schema::create('trip_vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('vehicle_name'); 
            $table->string('registration_number');
            $table->enum('type', ['AC', 'Non/AC']);
            $table->integer('seating_capacity');
            $table->string('status')->default('active'); // e.g., active, inactive, under_maintenance
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_vehicles');
    }
};
