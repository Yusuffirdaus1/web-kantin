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
        Schema::table('payments', function (Blueprint $table) {
            // Make proof_path nullable for balance payments
            $table->string('proof_path')->nullable()->change();
            
            // Add new columns
            $table->decimal('amount', 15, 2)->after('order_id');
            $table->enum('payment_method', ['BALANCE', 'TRANSFER', 'CASH'])->default('BALANCE')->after('amount');
            $table->enum('status', ['PENDING', 'PAID', 'FAILED'])->default('PENDING')->after('payer_name');
            
            // Drop old method column
            $table->dropColumn('method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('proof_path')->nullable(false)->change();
            $table->dropColumn(['amount', 'payment_method', 'status']);
            $table->string('method')->default('transfer')->after('order_id');
        });
    }
};
