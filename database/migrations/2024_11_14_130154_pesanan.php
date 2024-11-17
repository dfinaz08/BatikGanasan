<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->bigIncrements('id_pesanan');
            $table->unsignedBigInteger('id_barang'); //kolom foreign key dari tabel barang
            $table->unsignedBigInteger('id'); //id_user
            $table->integer('total_harga')->length(15);
            $table->unsignedBigInteger('id_custom'); //id_custom dari tabel custom
            $table->enum('status', ['sudah', 'belum'])->default('belum');
            $table->date('tanggal_pesanan');

            $table->foreign('id_barang')->references('id_barang')->on('barang') //referensi dari tabel barang
            ->onDelete('cascade')
            ->onUpdate('cascade');

            //foreign key user
            $table->foreign('id')->references('id')->on('users')
            ->onDelete('cascade')
            ->onUpdate('cascade');

            $table->foreign('id_custom')->references('id_custom')->on('custom')
            ->onDelete('cascade')
            ->onUpdate('cascade');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
