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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('id_booking')->unique();
            $table->string('no_po');
            $table->date('tanggal');
            $table->time('jam');
            $table->integer('qty_kirim');
            $table->string('no_kendaraan');
            $table->string('driver');
            $table->timestamps();
            
            $table->foreign('no_po')->references('no_po')->on('purchase_orders')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
