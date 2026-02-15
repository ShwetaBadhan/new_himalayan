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
        Schema::table('leads', function (Blueprint $table) {
            // 🟢 Step 1: Pehle unique index hatao (default name use kare)
            $table->dropUnique(['email']);

            // 🟢 Step 2: Ab email column ko nullable bana do
            $table->string('email')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            // 🔴 Rollback ke time email ko wapas non-null aur unique bana do
            $table->string('email')->unique()->nullable(false)->change();
        });
    }
};
