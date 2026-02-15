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
        Schema::create('hotel_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('travel_detail_id')->nullable();
            $table->foreign('travel_detail_id')->references('id')->on('travel_details')->onDelete('cascade');
            $table->string('hotel_name')->nullable();
            $table->string('city_name')->nullable();
            $table->string('days')->nullable();
            $table->string('nights')->nullable();
            $table->string('star_rating')->nullable();
            $table->string('food')->nullable();
            $table->string('accommodation_type')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotel_details');
    }
};
