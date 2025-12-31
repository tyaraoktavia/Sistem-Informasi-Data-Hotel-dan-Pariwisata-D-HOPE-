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
            $table->decimal('bintang', 10, 3)->nullable()->change();
            $table->decimal('non_bintang', 10, 3)->nullable()->change();
            $table->decimal('gabungan', 10, 3)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('data_indikators', function (Blueprint $table) {
            $table->decimal('bintang', 10, 2)->nullable()->change();
            $table->decimal('non_bintang', 10, 2)->nullable()->change();
            $table->decimal('gabungan', 10, 2)->nullable()->change();
        });
    }
};