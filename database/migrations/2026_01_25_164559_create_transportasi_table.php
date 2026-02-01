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
        Schema::create('transportasi', function (Blueprint $table) {
            $table->id('id_transportasi');
            $table->string('nama');
            $table->string('kode_warna');
            $table->enum('tipe', ['Angkot', 'Bus']);
            $table->string('jam_operasional');
            $table->string('pembayaran');
            $table->integer('tarif_umum');
            $table->integer('tarif_khusus');

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->foreign('created_by')->references('id_admin')->on('admin');
            $table->foreign('updated_by')->references('id_admin')->on('admin');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transportasi');
    }
};
