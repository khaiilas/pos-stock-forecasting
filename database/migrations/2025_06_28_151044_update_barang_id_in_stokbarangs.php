<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stokbarangs', function (Blueprint $table) {
            // Hapus foreign key lama
            $table->dropForeign(['barang_id']);

            // Ubah kolom barang_id menjadi nullable
            $table->unsignedBigInteger('barang_id')->nullable()->change();

            // Tambah foreign key baru tanpa cascade, gunakan nullOnDelete
            $table->foreign('barang_id')
                  ->references('id')
                  ->on('barangs')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('stokbarangs', function (Blueprint $table) {
            // Hapus foreign key baru
            $table->dropForeign(['barang_id']);

            // Ubah kembali kolom menjadi tidak nullable
            $table->unsignedBigInteger('barang_id')->nullable(false)->change();

            // Tambah kembali foreign key lama dengan cascade delete
            $table->foreign('barang_id')
                  ->references('id')
                  ->on('barangs')
                  ->onDelete('cascade');
        });
    }
};
