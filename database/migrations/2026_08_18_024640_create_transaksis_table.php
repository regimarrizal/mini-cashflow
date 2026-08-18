<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_transaksi', 100);
            $table->enum('jenis', ['masuk', 'keluar']);
            $table->integer('nominal');
            $table->date('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};