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
        Schema::create('flight_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('travel_detail_id')->nullable();
            $table->foreign('travel_detail_id')->references('id')->on('travel_details')->onDelete('cascade');
            $table->string('flight_name')->nullable();
            $table->string('departure_location')->nullable();
            $table->time('departure_time')->nullable();
            $table->string('arrival_location')->nullable();
            $table->time('arrival_time')->nullable();
            $table->string('class')->nullable();
            $table->string('ticket_price')->nullable();
            $table->string('flight_screenshot')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_details');
    }
};
