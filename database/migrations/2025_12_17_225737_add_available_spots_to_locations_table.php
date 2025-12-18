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
        Schema::table('locations', function (Blueprint $table) {
            $table->integer('available_motorcycle')->default(0)->after('max_motorcycle');
            $table->integer('available_car')->default(0)->after('max_car');
            $table->integer('available_truck_bus_other')->default(0)->after('max_truck_bus_other');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn(['available_motorcycle', 'available_car', 'available_truck_bus_other']);
        });
    }
};
