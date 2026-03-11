<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, handle duplicate stores
        // Keep only the oldest store for each seller and delete the rest
        $duplicates = DB::table('stores')
            ->select('seller_id', DB::raw('MIN(id) as keep_id'))
            ->groupBy('seller_id')
            ->having(DB::raw('COUNT(*)'), '>', 1)
            ->get();
        
        foreach ($duplicates as $duplicate) {
            // Delete all stores for this seller except the oldest one
            DB::table('stores')
                ->where('seller_id', $duplicate->seller_id)
                ->where('id', '!=', $duplicate->keep_id)
                ->delete();
        }
        
        Schema::table('stores', function (Blueprint $table) {
            // Add unique constraint for seller_id (1 seller = 1 store)
            $table->unique('seller_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropUnique(['seller_id']);
        });
    }
};
