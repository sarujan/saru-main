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
        Schema::create('outside_hires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_vehicle_id')
                  ->constrained()
                  ->onDelete('cascade'); // optional, depends on your use case
            $table->string('km_start'); 
            $table->string('km_end');
            $table->string('fixed_rate'); 
            $table->string('extra_km_rate'); 
            $table->string('approved_hours'); 
            $table->string('extra_hours'); 
            $table->string('status')->default('active'); // e.g., active, inactive, under_maintenance
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outside_hires');
    }
};
