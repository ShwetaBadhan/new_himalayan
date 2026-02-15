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
        Schema::create('day_wise_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('travel_detail_id')->nullable();
            $table->foreign('travel_detail_id')->references('id')->on('travel_details')->onDelete('cascade');
            $table->string('total_days')->nullable();
            $table->text('title')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('day_wise_details');
    }
};
