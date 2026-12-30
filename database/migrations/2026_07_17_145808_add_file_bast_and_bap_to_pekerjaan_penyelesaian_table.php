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
        Schema::table('transaksi.pekerjaan_penyelesaian', function (Blueprint $table) {
            $table->text('file_bast')->nullable();
            $table->text('file_bap')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksi.pekerjaan_penyelesaian', function (Blueprint $table) {
            $table->dropColumn(['file_bast', 'file_bap']);
        });
    }
};
