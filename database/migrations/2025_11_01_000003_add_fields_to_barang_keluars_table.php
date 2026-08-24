<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barang_keluars', function (Blueprint $table) {
            $table->foreignId('barang_id')->nullable()->constrained('barangs')->onDelete('cascade');
            $table->date('tanggal')->nullable();
            $table->renameColumn('jumlah', 'jumlah_keluar');
            $table->index(['barang_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::table('barang_keluars', function (Blueprint $table) {
            $table->dropForeign(['barang_id']);
            $table->dropIndex(['barang_id', 'tanggal']);
            $table->dropColumn(['barang_id', 'tanggal']);
            $table->renameColumn('jumlah_keluar', 'jumlah');
        });
    }
};

