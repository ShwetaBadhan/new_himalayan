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
        Schema::create('installment_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_detail_id')->nullable(); 
            $table->foreign('account_detail_id')->references('id')->on('account_details')->onDelete('cascade');
            $table->unsignedBigInteger('lead_id')->nullable(); 
            $table->foreign('lead_id')->references('id')->on('leads')->onDelete('cascade');       
            $table->unsignedBigInteger('itinerary_id')->nullable();
            $table->foreign('itinerary_id')->references('id')->on('travel_details')->onDelete('cascade');
            $table->integer('no_of_installments')->nullable();
            $table->string('installment')->nullable();             
            $table->string('status')->nullable();              
            $table->decimal('amount', 20, 2)->nullable();         
            $table->date('payment_date')->nullable();              
            $table->text('notes')->nullable();                      
            $table->decimal('base_price', 20, 2)->nullable();     
            $table->decimal('tcs', 20, 2)->nullable();             
            $table->decimal('sub_total', 20, 2)->nullable();        
            $table->decimal('total_price', 20, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('installment_details');
    }
};
