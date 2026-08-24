<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('stokbarangs', function (Blueprint $table) {
            $table->decimal('harga', 10, 2)->after('stock'); // atau sesuaikan posisinya
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stokbarangs', function (Blueprint $table) {
            //
        });
    }
};
