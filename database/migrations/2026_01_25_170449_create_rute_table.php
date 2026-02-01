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
        Schema::create('rute', function (Blueprint $table) {
            $table->id('id_rute');
            $table->string('nama_rute');
            $table->text('jalur_geojson');
            $table->text('deskripsi');

            $table->unsignedBiginteger('id_transportasi');
            $table->unsignedBiginteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->foreign('id_transportasi')->references('id_transportasi')->on('transportasi')->onDelete('cascade');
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
        Schema::dropIfExists('rute');
    }
};
