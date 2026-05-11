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
        Schema::table('pengaduans', function (Blueprint $table) {
            $table->date('tanggal')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('instansi')->nullable();
            $table->string('kategori')->nullable();
            $table->string('instansi_judicial')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            $table->dropColumn('tanggal');
            $table->dropColumn('lokasi');
            $table->dropColumn('instansi');
            $table->dropColumn('kategori');
            $table->dropColumn('instansi_judicial');
        });
    }
};
