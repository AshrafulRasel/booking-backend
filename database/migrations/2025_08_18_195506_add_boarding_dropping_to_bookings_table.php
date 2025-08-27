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
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('boarding_station_id')->nullable()->after('schedule_id')->constrained('stations');
            $table->foreignId('dropping_station_id')->nullable()->after('boarding_station_id')->constrained('stations');
            $table->time('boarding_time')->nullable()->after('dropping_station_id');
            $table->time('dropping_time')->nullable()->after('boarding_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['boarding_time', 'dropping_time']);
            $table->dropForeign(['boarding_station_id']);
            $table->dropForeign(['dropping_station_id']);
            $table->dropColumn(['boarding_station_id', 'dropping_station_id']);
        });
    }
};
