<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('confirm_quotations', function (Blueprint $table) {
            $table->id();
            $table->string('quotation_no')->nullable();
            $table->string('customer_name');
            $table->string('phone_number');
            $table->string('email_address');
            $table->text('special_requests')->nullable();
            $table->unsignedBigInteger('bus_type_id');
            $table->string('hire_type');
            $table->integer('number_of_buses');
            $table->string('pickup_location');
            $table->json('drop_locations');
            $table->decimal('total_distance', 8, 2);
            $table->decimal('estimated_amount', 10, 2);
            $table->string('company_name')->nullable();
            $table->date('pickup_date')->nullable();
            $table->time('pickup_time')->nullable();
            $table->date('drop_date')->nullable();
            $table->time('drop_time')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('confirm_quotations');
    }
};