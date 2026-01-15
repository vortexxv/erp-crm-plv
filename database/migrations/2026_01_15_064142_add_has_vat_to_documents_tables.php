<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->boolean('has_vat')->default(true)->after('total');
        });
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->boolean('has_vat')->default(true)->after('total');
        });
        Schema::table('invoices', function (Blueprint $table) {
            $table->boolean('has_vat')->default(true)->after('total');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->dropColumn('has_vat');
        });
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dropColumn('has_vat');
        });
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('has_vat');
        });
    }
};
