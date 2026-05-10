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
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('confirmation_code')->nullable()->unique();
            $table->unsignedBigInteger('property_id');
            $table->string('property_name')->nullable();
            $table->date('check_in');
            $table->date('check_out');
            $table->decimal('total_price', 15, 2);
            $table->string('status')->default('pending'); // pending, reserved, booked, cancelled
            $table->json('rooms_data')->nullable();
            $table->json('booker_data')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
