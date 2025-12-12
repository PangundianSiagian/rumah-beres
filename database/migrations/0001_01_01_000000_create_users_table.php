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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('email', 255)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password', 255);

            // Kolom tambahan sesuai SQL kamu
            $table->enum('role', ['user', 'technician'])->default('user');
            
            // Relasi ke categories (penting ini ada setelah tabel categories dibuat)
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();

            $table->string('phone_number', 15)->nullable();
            $table->string('image', 255)->nullable();
            $table->text('bio')->nullable();
            $table->text('address')->nullable();
            
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};