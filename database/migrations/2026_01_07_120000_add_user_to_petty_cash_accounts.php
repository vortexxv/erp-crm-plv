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
        Schema::table('petty_cash_accounts', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->boolean('is_personal')->default(false)->after('description');
            $table->string('currency')->default('DZD')->after('initial_balance');
        });

        // Add user_id to transactions if not exists
        Schema::table('petty_cash_transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('petty_cash_transactions', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('petty_cash_accounts', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'is_personal', 'currency']);
        });

        Schema::table('petty_cash_transactions', function (Blueprint $table) {
            if (Schema::hasColumn('petty_cash_transactions', 'user_id')) {
                $table->dropColumn('user_id');
            }
        });
    }
};