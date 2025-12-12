<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Only rename if 'tamu' exists and 'tamus' doesn't
        if (Schema::hasTable('tamu') && !Schema::hasTable('tamus')) {
            Schema::rename('tamu', 'tamus');
        }
    }

    public function down()
    {
        if (Schema::hasTable('tamus')) {
            Schema::rename('tamus', 'tamu');
        }
    }
};