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
            if (!Schema::hasColumn('pengaduans', 'tanggal')) {
                $table->date('tanggal')->nullable();
            }
            if (!Schema::hasColumn('pengaduans', 'lokasi')) {
                $table->string('lokasi')->nullable();
            }
            if (!Schema::hasColumn('pengaduans', 'instansi')) {
                $table->string('instansi')->nullable();
            }
            if (!Schema::hasColumn('pengaduans', 'kategori')) {
                $table->string('kategori')->nullable();
            }
            if (!Schema::hasColumn('pengaduans', 'instansi_judicial')) {
                $table->string('instansi_judicial')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            if (Schema::hasColumn('pengaduans', 'tanggal')) {
                $table->dropColumn('tanggal');
            }
            if (Schema::hasColumn('pengaduans', 'lokasi')) {
                $table->dropColumn('lokasi');
            }
            if (Schema::hasColumn('pengaduans', 'instansi')) {
                $table->dropColumn('instansi');
            }
            if (Schema::hasColumn('pengaduans', 'kategori')) {
                $table->dropColumn('kategori');
            }
            if (Schema::hasColumn('pengaduans', 'instansi_judicial')) {
                $table->dropColumn('instansi_judicial');
            }
        });
    }
};
