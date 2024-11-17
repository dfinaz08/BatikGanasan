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
        Schema::create('cart', function (Blueprint $table) {
            $table->bigIncrements('id_cart');
            $table->unsignedBigInteger('id_barang'); //kolom foreign key dari tabel barang
            $table->unsignedBigInteger('id'); //id_user
            $table->enum('status', ['Ada', 'Tidak'])->default('Ada');
            $table->integer('qty');
            $table->integer('sub_total');
            $table->timestamps();

            $table
                ->foreign('id_barang')
                ->references('id_barang')
                ->on('barang') //referensi dari tabel barang
                ->onDelete('cascade')
                ->onUpdate('cascade');

            //foreign key user
            $table->foreign('id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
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
