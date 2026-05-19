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
    // Dikosongkan karena kolom 'role' sudah ada di migrasi 0001_01_01_000000_create_users_table.php
    // Menambahkan kolom yang sama dua kali akan menyebabkan error.
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
