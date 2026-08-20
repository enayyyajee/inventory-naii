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
        Schema::create('barang_keluars', function (Blueprint $table) {
        $table->id();
        $table->string('nama_barang'); // 👈 Pastikan kolom ini ADA
        $table->string('nama_customer');    // 👈 Pastikan kolom ini ADA
        $table->integer('jumlah');     // 👈 Pastikan kolom ini ADA
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_keluars');
    }
};
