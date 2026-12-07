<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom periode_id (nullable FK ke periodes) pada tiga tabel transaksi.
     * Nullable agar data lama yang belum memiliki periode tetap valid.
     * Data lama akan menampilkan periode_id = null dan dikecualikan dari filter periode baru.
     */
    public function up(): void
    {
        Schema::table('setoran_hafalan', function (Blueprint $table) {
            $table->foreignId('periode_id')
                ->nullable()
                ->after('ustadz_id')
                ->constrained('periodes')
                ->nullOnDelete();
            $table->index('periode_id');
        });

        Schema::table('murajaah', function (Blueprint $table) {
            $table->foreignId('periode_id')
                ->nullable()
                ->after('ustadz_id')
                ->constrained('periodes')
                ->nullOnDelete();
            $table->index('periode_id');
        });

        Schema::table('target_hafalan', function (Blueprint $table) {
            $table->foreignId('periode_id')
                ->nullable()
                ->after('ustadz_id')
                ->constrained('periodes')
                ->nullOnDelete();
            $table->index('periode_id');
        });
    }

    public function down(): void
    {
        Schema::table('setoran_hafalan', function (Blueprint $table) {
            $table->dropForeign(['periode_id']);
            $table->dropIndex(['periode_id']);
            $table->dropColumn('periode_id');
        });

        Schema::table('murajaah', function (Blueprint $table) {
            $table->dropForeign(['periode_id']);
            $table->dropIndex(['periode_id']);
            $table->dropColumn('periode_id');
        });

        Schema::table('target_hafalan', function (Blueprint $table) {
            $table->dropForeign(['periode_id']);
            $table->dropIndex(['periode_id']);
            $table->dropColumn('periode_id');
        });
    }
};
