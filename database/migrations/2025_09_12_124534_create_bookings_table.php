<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('telepon');
            $table->string('email')->nullable();
            $table->integer('jumlah_peserta')->default(2);
            $table->date('tanggal'); // TAMBAH INI
            $table->text('catatan')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
            $table->string('trip_name');
            $table->integer('harga_per_orang');
            $table->integer('total_bayar');
            $table->string('bukti_pembayaran')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};
