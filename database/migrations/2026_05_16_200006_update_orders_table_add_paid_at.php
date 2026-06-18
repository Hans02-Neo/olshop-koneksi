<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan kolom-kolom baru ke tabel orders yang sudah ada
        Schema::table('orders', function (Blueprint $table) {
            // Tambah paid_at untuk tracking waktu pembayaran dikonfirmasi
            $table->timestamp('paid_at')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('paid_at');
        });
    }
};
