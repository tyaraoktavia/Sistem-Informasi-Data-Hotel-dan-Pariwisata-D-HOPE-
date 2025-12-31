<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('berita_statistiks', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('image_path');
            $table->integer('bulan');
            $table->year('tahun');
            $table->text('deskripsi');
            $table->string('link_download');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita_statistiks');
    }
};
