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
        // Purchases
        Schema::table('purchases', function (Blueprint $table) {

            $table->foreign('supplier_id')
                ->references('supplier_id')
                ->on('suppliers')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('item_id')
                ->references('item_id')
                ->on('inventories')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

        });

        // Stock In
        Schema::table('stock_ins', function (Blueprint $table) {

            $table->foreign('supplier_id')
                ->references('supplier_id')
                ->on('suppliers')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('item_id')
                ->references('item_id')
                ->on('inventories')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

        });

        // Stock Out
        Schema::table('stock_outs', function (Blueprint $table) {

            $table->foreign('item_id')
                ->references('item_id')
                ->on('inventories')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('homestay_unit_id')
                ->references('homestay_unit_id')
                ->on('homestay_units')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

        });

        // Damage / Missing
        Schema::table('damage_missing_records', function (Blueprint $table) {

            $table->foreign('item_id')
                ->references('item_id')
                ->on('inventories')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropForeign(['item_id']);
        });

        Schema::table('stock_ins', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropForeign(['item_id']);
        });

        Schema::table('stock_outs', function (Blueprint $table) {
            $table->dropForeign(['item_id']);
            $table->dropForeign(['homestay_unit_id']);
        });

        Schema::table('damage_missing_records', function (Blueprint $table) {
            $table->dropForeign(['item_id']);
        });
    }
};