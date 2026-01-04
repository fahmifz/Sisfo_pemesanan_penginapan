<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id')->nullable();


            $table->foreignId('penginapan_id')
                  ->constrained('penginapan')
                  ->onDelete('cascade');

            $table->date('tanggal_checkin');
            $table->date('tanggal_checkout');
            $table->integer('total_harga');
            $table->string('status')->default('Pending');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pemesanan');
    }
};
