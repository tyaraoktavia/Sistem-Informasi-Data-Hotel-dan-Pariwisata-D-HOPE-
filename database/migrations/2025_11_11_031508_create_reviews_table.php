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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->enum('reviewable_type', ['hotel', 'pariwisata']);
            $table->unsignedBigInteger('reviewable_id');
            $table->string('name');
            $table->string('phone', 20);
            $table->tinyInteger('rating_pelayanan');
            $table->tinyInteger('rating_fasilitas');
            $table->tinyInteger('rating_aksesibilitas');
            $table->tinyInteger('rating_kebersihan');
            $table->tinyInteger('rating_keamanan');
            $table->enum('feedback_type', ['tidak_ada', 'keluhan', 'saran', 'apresiasi', 'lainnya']);
            $table->text('message')->nullable();
            $table->boolean('is_approved')->default(true);
            $table->timestamps();

            $table->index(['reviewable_type', 'reviewable_id']);
            $table->index('created_at');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
