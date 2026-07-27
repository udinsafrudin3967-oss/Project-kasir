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
    Schema::create('pesanans', function (Blueprint $table) {
        $table->id();
        $table->string('kode_pesanan')->unique();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('pelanggan_id')->nullable()->constrained()->onDelete('set null');
        $table->integer('total');
        $table->integer('bayar');
        $table->integer('kembalian');
        $table->enum('status', ['pending', 'paid', 'completed', 'cancelled'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
