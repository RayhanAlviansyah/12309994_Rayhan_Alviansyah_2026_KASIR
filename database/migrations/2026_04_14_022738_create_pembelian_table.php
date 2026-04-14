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
Schema::create('pembelian', function (Blueprint $table) {
    $table->id();
    $table->string('nama_pelanggan')->nullable();
    $table->integer('total_harga');
    $table->integer('total_akhir')->nullable();
    $table->integer('diskon')->nullable();
    $table->integer('total_bayar');
    $table->integer('kembalian');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembelian');
    }
};
