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
        Schema::table('user_attendances', function (Blueprint $table) {

            $table->decimal('latitude', 10, 7)->nullable()->after('logout_time');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->string('country')->nullable()->after('longitude');
            $table->string('state')->nullable()->after('country');
            $table->string('city')->nullable()->after('state');
            $table->text('address')->nullable()->after('city');
            $table->string('ip_address')->nullable()->after('address');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_attendances', function (Blueprint $table) {
        $table->dropColumn(['latitude','longitude','country','state','city','address','ip_address']);

        });
    }
};
