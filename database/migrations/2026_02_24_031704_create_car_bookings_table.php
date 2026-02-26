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
      Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('country');
            $table->string('state')->nullable();
            $table->string('postcode');
            $table->string('city');
            $table->string('street');
            $table->timestamps();
      });

      Schema::create('bookings', function (Blueprint $table) {
          $table->id();
          $table->foreignId('user_id')->constrained('users');
          $table->foreignId('addresses_id')->constrained('addresses');
          $table->foreignId('car_id')->constrained('cars');
          $table->date('start_date');
          $table->date('end_date');
          $table->decimal('daily_price', 6, 2);
          $table->timestamps();
      });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('bookings');
    }
};
