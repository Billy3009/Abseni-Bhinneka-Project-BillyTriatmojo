<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi_guru', function (Blueprint $table) {
            if (! Schema::hasColumn('absensi_guru', 'foto'))        $table->string('foto')->nullable();
            if (! Schema::hasColumn('absensi_guru', 'latitude'))    $table->decimal('latitude', 10, 7)->nullable();
            if (! Schema::hasColumn('absensi_guru', 'longitude'))   $table->decimal('longitude', 10, 7)->nullable();
            if (! Schema::hasColumn('absensi_guru', 'akurasi'))     $table->float('akurasi')->nullable();
            if (! Schema::hasColumn('absensi_guru', 'jarak_meter')) $table->unsignedInteger('jarak_meter')->nullable();
            if (! Schema::hasColumn('absensi_guru', 'terlambat'))   $table->boolean('terlambat')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('absensi_guru', function (Blueprint $table) {
            $table->dropColumn(['foto', 'latitude', 'longitude', 'akurasi', 'jarak_meter', 'terlambat']);
        });
    }
};