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
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();

        // RELASI ke customers
        $table->foreignId('customer_id')
            ->constrained()
            ->cascadeOnDelete();

        // TAMBAHKAN RELASI ke services (Ini yang bikin error tadi)
        $table->foreignId('service_id')
            ->constrained()
            ->cascadeOnDelete();

        // DATA TRANSAKSI (Disamakan dengan field list di error SQL kamu)
        $table->string('kode_transaksi')->unique()->nullable(); // nullable jika kode dibuat otomatis setelah simpan
        $table->integer('qty')->default(1);
        $table->integer('harga'); // Menampung harga per layanan
        $table->integer('total'); // Menampung total (qty * harga)

        // STATUS
        // Sesuaikan enum dengan 'proses' karena di error SQL kamu statusnya 'proses'
        $table->enum('status', ['pending', 'proses', 'selesai', 'diambil'])
            ->default('proses');

        $table->text('catatan')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
