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
        Schema::create('homestay_units', function (Blueprint $table) {
            $table->string('homestay_unit_id')->primary();
            $table->string('unit_name');
            $table->string('unit_location');
            $table->string('unit_status');
            $table->date('created_date');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homestay_units');
    }
};
