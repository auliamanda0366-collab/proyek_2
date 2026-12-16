<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('admin') && !Schema::hasColumn('admin', 'foto_profil')) {
            Schema::table('admin', function (Blueprint $table) {
                $table->string('foto_profil')->nullable()->after('phone');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('admin') && Schema::hasColumn('admin', 'foto_profil')) {
            Schema::table('admin', function (Blueprint $table) {
                $table->dropColumn('foto_profil');
            });
        }
    }
};
