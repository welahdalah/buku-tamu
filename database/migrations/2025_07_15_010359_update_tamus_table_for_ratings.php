<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        $tableName = Schema::hasTable('tamus') ? 'tamus' : 'tamu';
        
        Schema::table($tableName, function (Blueprint $table) use ($tableName) {
            // 1. Hapus kolom rating lama jika ada
            if (Schema::hasColumn($tableName, 'rating')) {
                $table->dropColumn('rating');
            }
            
            // 2. Tambahkan kolom baru (jika belum ada)
            if (!Schema::hasColumn($tableName, 'rating_pelayanan')) {
                $table->unsignedTinyInteger('rating_pelayanan')->nullable()->after('foto');
            }
            
            if (!Schema::hasColumn($tableName, 'rating_fasilitas')) {
                $table->unsignedTinyInteger('rating_fasilitas')->nullable()->after('rating_pelayanan');
            }
            
            if (!Schema::hasColumn($tableName, 'rating_kebersihan')) {
                $table->unsignedTinyInteger('rating_kebersihan')->nullable()->after('rating_fasilitas');
            }
            
            if (!Schema::hasColumn($tableName, 'rating_average')) {
                $table->decimal('rating_average', 3, 2)->nullable()->after('rating_kebersihan');
            }
            
            if (!Schema::hasColumn($tableName, 'rating_text')) {
                $table->string('rating_text', 20)->nullable()->after('rating_average');
            }
        });
    }

    public function down()
    {
        $tableName = Schema::hasTable('tamus') ? 'tamus' : 'tamu';
        
        Schema::table($tableName, function (Blueprint $table) use ($tableName) {
            // 1. Kembalikan kolom rating lama jika dihapus
            if (!Schema::hasColumn($tableName, 'rating')) {
                $table->string('rating', 15)->nullable();
            }
            
            // 2. Hapus kolom baru jika ada
            $columnsToDrop = [
                'rating_pelayanan',
                'rating_fasilitas',
                'rating_kebersihan',
                'rating_average',
                'rating_text'
            ];
            
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn($tableName, $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};