<?php

// database/migrations/xxxx_add_status_to_aktivitas_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('aktivitas', function (Blueprint $table) {
            // Tambahkan kolom status, menggunakan enum, dan taruh setelah kolom 'deskripsi'
            $table->enum('status', ['Belum', 'Selesai'])->default('Belum')->after('deskripsi');
        });
    }

    public function down()
    {
        Schema::table('aktivitas', function (Blueprint $table) {
            // Jika rollback, hapus kolom status
            $table->dropColumn('status');
        });
    }
};