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
            // Remove old rating column if exists
            if (Schema::hasColumn($tableName, 'rating')) {
                $table->dropColumn('rating');
            }
            
            // Only add new columns if they don't exist
            if (!Schema::hasColumn($tableName, 'service_rating')) {
                $table->unsignedTinyInteger('service_rating')->nullable()->after('foto');
            }
            
            if (!Schema::hasColumn($tableName, 'facility_rating')) {
                $table->unsignedTinyInteger('facility_rating')->nullable()->after('service_rating');
            }
            
            if (!Schema::hasColumn($tableName, 'cleanliness_rating')) {
                $table->unsignedTinyInteger('cleanliness_rating')->nullable()->after('facility_rating');
            }
            
            if (!Schema::hasColumn($tableName, 'average_rating')) {
                $table->decimal('average_rating', 3, 2)->nullable()->after('cleanliness_rating');
            }
            
            if (!Schema::hasColumn($tableName, 'rating_text')) {
                $table->string('rating_text', 20)->nullable()->after('average_rating');
            }
        });
    }

    public function down()
    {
        $tableName = Schema::hasTable('tamus') ? 'tamus' : 'tamu';
        
        Schema::table($tableName, function (Blueprint $table) use ($tableName) {
            // Only add back old rating if it was removed
            if (!Schema::hasColumn($tableName, 'rating')) {
                $table->string('rating', 15)->nullable();
            }
            
            // Remove new columns if they exist
            $columnsToDrop = [
                'service_rating',
                'facility_rating',
                'cleanliness_rating',
                'average_rating',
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