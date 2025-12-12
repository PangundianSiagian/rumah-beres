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
        // Kolom untuk "Home Appliances" (Contoh: Midea AC)
        $table->string('item_name')->nullable(); 
        
        // Kolom untuk "Description" (Keluhan)
        $table->text('problem_description')->nullable();
    });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};