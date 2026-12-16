<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi_murids', function (Blueprint $table) {
            if (! Schema::hasColumn('absensi_murids', 'latitude'))    $table->decimal('latitude', 10, 7)->nullable();
            if (! Schema::hasColumn('absensi_murids', 'longitude'))   $table->decimal('longitude', 10, 7)->nullable();
            if (! Schema::hasColumn('absensi_murids', 'akurasi'))     $table->float('akurasi')->nullable();
            if (! Schema::hasColumn('absensi_murids', 'jarak_meter')) $table->unsignedInteger('jarak_meter')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('absensi_murids', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'akurasi', 'jarak_meter']);
        });
    }
};