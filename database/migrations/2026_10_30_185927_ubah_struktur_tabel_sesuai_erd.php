
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Lepaskan foreign key produk terlebih dahulu
        Schema::table('produks', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
        });

        // 2. Ubah nama tabel
        Schema::rename('kategoris', 'kategori');
        Schema::rename('produks', 'produk');

        // 3. Ubah kolom tabel kategori
        Schema::table('kategori', function (Blueprint $table) {
            $table->renameColumn('id', 'id_kategori');
            $table->renameColumn('nama', 'nama_kategori');
            $table->renameColumn('deskripsi', 'deskripsi_kategori');
        });

        // 4. Ubah kolom tabel produk
        Schema::table('produk', function (Blueprint $table) {
            $table->renameColumn('id', 'id_produk');
            $table->renameColumn('kategori_id', 'id_kategori');
            $table->renameColumn('nama', 'nama_produk');
            $table->renameColumn('deskripsi', 'deskripsi_produk');
            $table->renameColumn('harga', 'harga_produk');

            // Tambahkan status produk sesuai ERD
            $table->string('status_produk')
                  ->default('tersedia');
        });

        // 5. Buat kembali relasi foreign key
        Schema::table('produk', function (Blueprint $table) {
            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('kategori')
                ->onDelete('cascade');
        });

        // 6. Buat tabel admin sesuai ERD
        Schema::create('admin', function (Blueprint $table) {
            $table->id('id_admin');
            $table->string('username')->unique();
            $table->string('password');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Lepaskan foreign key
        Schema::table('produk', function (Blueprint $table) {
            $table->dropForeign(['id_kategori']);
        });

        // Hapus kolom status
        Schema::table('produk', function (Blueprint $table) {
            $table->dropColumn('status_produk');
        });

        // Kembalikan nama kolom produk
        Schema::table('produk', function (Blueprint $table) {
            $table->renameColumn('id_produk', 'id');
            $table->renameColumn('id_kategori', 'kategori_id');
            $table->renameColumn('nama_produk', 'nama');
            $table->renameColumn('deskripsi_produk', 'deskripsi');
            $table->renameColumn('harga_produk', 'harga');
        });

        // Kembalikan nama kolom kategori
        Schema::table('kategori', function (Blueprint $table) {
            $table->renameColumn('id_kategori', 'id');
            $table->renameColumn('nama_kategori', 'nama');
            $table->renameColumn('deskripsi_kategori', 'deskripsi');
        });

        // Kembalikan nama tabel
        Schema::rename('produk', 'produks');
        Schema::rename('kategori', 'kategoris');

        // Kembalikan foreign key
        Schema::table('produks', function (Blueprint $table) {
            $table->foreign('kategori_id')
                ->references('id')
                ->on('kategoris')
                ->onDelete('cascade');
        });

        Schema::dropIfExists('admin');
    }
};
