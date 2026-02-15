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
        Schema::create('account_details', function (Blueprint $table) {
            $table->id();

             $table->unsignedBigInteger('lead_id')->nullable(); 
             $table->foreign('lead_id')->references('id')->on('leads')->onDelete('cascade');       
             $table->unsignedBigInteger('itinerary_id')->nullable();
             $table->foreign('itinerary_id')->references('id')->on('travel_details')->onDelete('cascade');
             $table->string('client_name')->nullable();
             $table->string('mobile')->nullable();       
             $table->string('email')->nullable();       
             $table->string('invoice_no')->nullable(); 
             $table->string('destination')->nullable();   
             $table->decimal('price', 20, 2)->nullable(); 
             $table->date('start_date')->nullable();      
             $table->integer('total_days')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_details');
    }
};
