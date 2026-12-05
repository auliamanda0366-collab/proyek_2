<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom gambar sudah tersedia di database.
        // Tidak perlu menambahkan kolom lagi.
    }

    public function down(): void
    {
        // Tidak melakukan penghapusan karena kolom
        // gambar sudah ada sebelum migration ini.
    }
};