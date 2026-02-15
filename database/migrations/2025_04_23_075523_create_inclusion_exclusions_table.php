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
        Schema::create('inclusion_exclusions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('travel_detail_id')->nullable();
            $table->foreign('travel_detail_id')->references('id')->on('travel_details')->onDelete('cascade');
            $table->unsignedBigInteger('inclusion_and_exclusion_id')->nullable();
            $table->foreign('inclusion_and_exclusion_id')->references('id')->on('inclusion_and_exclusions')->onDelete('cascade');
            $table->text('inclusion')->nullable();
            $table->text('exclusion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inclusion_exclusions');
    }
};
