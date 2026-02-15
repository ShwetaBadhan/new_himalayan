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
        Schema::create('terms_conditions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('travel_detail_id')->nullable();
            $table->foreign('travel_detail_id')->references('id')->on('travel_details')->onDelete('cascade');
            $table->unsignedBigInteger('terms_and_conditions_id')->nullable();
            $table->foreign('terms_and_conditions_id')->references('id')->on('terms_and_conditions')->onDelete('cascade');
            $table->text('terms_conditions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('terms_conditions');
    }
};
