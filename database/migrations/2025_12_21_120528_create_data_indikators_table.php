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
        Schema::create('data_indikators', function (Blueprint $table) {
            $table->id();
            $table->string('jenis'); // TPK, RLM, TPGK, TPTT, Wisnus Asal, Wisnus Tujuan
            $table->integer('tahun');
            $table->integer('bulan');
            $table->decimal('bintang', 10, 2)->nullable();
            $table->decimal('non_bintang', 10, 2)->nullable();
            $table->decimal('gabungan', 10, 2)->nullable();
            $table->bigInteger('jumlah_wisnus')->nullable();
            $table->timestamps();

            $table->index(['jenis', 'tahun', 'bulan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_indikators');
    }
};