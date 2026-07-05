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
        Schema::create('damage_missing_records', function (Blueprint $table) {
            $table->string('damage_report_id')->primary();

            $table->string('item_id');
            $table->string('report_type');

            $table->integer('quantity');
            $table->text('report_notes');

            $table->string('item_image')->nullable();

            $table->string('reported_by');
            $table->date('report_date');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('damage_missing_records');
    }
};
