<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('id');
            $table->string('phone', 20)->nullable()->after('password');
            $table->enum('role', ['super_admin', 'hotel_admin', 'pariwisata_admin'])->after('phone');
            $table->boolean('is_active')->default(true)->after('role');
            
            $table->foreignId('hotel_id')->nullable()->after('is_active')->constrained()->onDelete('cascade');
            $table->foreignId('pariwisata_id')->nullable()->after('hotel_id')->constrained()->onDelete('cascade');

            $table->index('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropConstrainedForeignId('hotel_id');
            $table->dropConstrainedForeignId('pariwisata_id');
            $table->dropColumn(['username', 'phone', 'role', 'is_active']);
        });
    }
};
