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
            // Cek dulu biar gak error kalau kolomnya udah ada
            if (!Schema::hasColumn('bookings', 'item_name')) {
                $table->string('item_name')->nullable()->after('category_id');
            }
            
            if (!Schema::hasColumn('bookings', 'problem_description')) {
                $table->text('problem_description')->nullable()->after('item_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            //
        });
    }
};
