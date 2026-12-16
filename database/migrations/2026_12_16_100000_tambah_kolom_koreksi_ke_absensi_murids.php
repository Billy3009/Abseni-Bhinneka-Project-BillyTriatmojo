<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom untuk fitur koreksi dan tandai alpa milik guru
        Schema::table('absensi_murids', function (Blueprint $table) {
            if (! Schema::hasColumn('absensi_murids', 'keterangan')) {
                $table->string('keterangan')->nullable();
            }
            if (! Schema::hasColumn('absensi_murids', 'diubah_oleh')) {
                $table->unsignedBigInteger('diubah_oleh')->nullable();
            }
        });

        // Siswa yang ditandai alpa/izin/sakit tidak punya jam scan, dan status bebas diisi
        Schema::table('absensi_murids', function (Blueprint $table) {
            $table->dateTime('waktu_absen')->nullable()->change();
            $table->string('status', 20)->default('hadir')->change();
        });

        // Satu siswa hanya boleh punya satu catatan per sesi (mencegah absen ganda)
        Schema::table('absensi_murids', function (Blueprint $table) {
            $table->unique(['sesi_absensi_id', 'siswa_id'], 'absensi_murids_sesi_siswa_unique');
        });
    }

    public function down(): void
    {
        Schema::table('absensi_murids', function (Blueprint $table) {
            $table->dropUnique('absensi_murids_sesi_siswa_unique');
        });

        Schema::table('absensi_murids', function (Blueprint $table) {
            $table->dropColumn(['keterangan', 'diubah_oleh']);
        });
    }
};