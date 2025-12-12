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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            
            $table->string('invoice_no', 50)->unique(); // Nomor Invoice Unik
            $table->decimal('service_fee', 12, 2);      // Biaya Jasa
            $table->decimal('parts_fee', 12, 2)->default(0.00); // Biaya Sparepart
            $table->decimal('total_amount', 12, 2);     // Total
            
            $table->text('parts_list')->nullable();
            $table->string('payment_method', 50)->nullable();
            $table->enum('status', ['unpaid', 'paid'])->default('unpaid');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};