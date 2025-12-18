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
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('vehicle_type', 50)->nullable()->after('status');
            $table->unsignedBigInteger('vehicle_type_id')->nullable()->after('vehicle_type');
            $table->foreign('vehicle_type_id')->references('id')->on('vehicle_types')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['vehicle_type_id']);
            $table->dropColumn(['vehicle_type', 'vehicle_type_id']);
        });
    }
};
