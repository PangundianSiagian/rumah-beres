<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // 1. Cek & Tambah category_id (jika belum ada)
            if (!Schema::hasColumn('bookings', 'category_id')) {
                $table->foreignId('category_id')->nullable()->after('technician_id')->constrained('categories')->onDelete('set null');
            }

            // 2. Cek & Tambah item_type (jika belum ada)
            if (!Schema::hasColumn('bookings', 'item_type')) {
                $table->string('item_type')->nullable()->after('category_id');
            }

            // 3. Cek & Tambah item_name (Ini yang bikin error tadi)
            if (!Schema::hasColumn('bookings', 'item_name')) {
                $table->string('item_name')->nullable()->after('item_type');
            }

            // 4. Cek & Tambah problem_description
            if (!Schema::hasColumn('bookings', 'problem_description')) {
                $table->text('problem_description')->nullable()->after('item_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['category_id', 'item_type', 'item_name', 'problem_description']);
        });
    }
};