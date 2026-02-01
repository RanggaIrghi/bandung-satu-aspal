<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up() {
        DB::statement('DROP TABLE IF EXISTS halte CASCADE');

        Schema::create('halte', function (Blueprint $table) {
            $table->id('id_halte');
            $table->unsignedBigInteger('id_rute');
            $table->foreign('id_rute')->references('id_rute')->on('rute')->onDelete('cascade');

            $table->string('nama_halte');
            $table->string('latitude');
            $table->string('longitude');

            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS rute CASCADE');
    }
};
