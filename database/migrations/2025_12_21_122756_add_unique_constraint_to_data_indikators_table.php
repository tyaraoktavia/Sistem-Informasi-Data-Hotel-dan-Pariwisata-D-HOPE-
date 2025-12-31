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
        Schema::table('data_indikators', function (Blueprint $table) {
            // Drop standard index first if it exists (Laravel default name convention)
            $table->dropIndex(['jenis', 'tahun', 'bulan']);
            
            // Add unique constraint
            $table->unique(['jenis', 'tahun', 'bulan'], 'unique_indikator_periode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('data_indikators', function (Blueprint $table) {
            $table->dropUnique('unique_indikator_periode');
            $table->index(['jenis', 'tahun', 'bulan']);
        });
    }
};