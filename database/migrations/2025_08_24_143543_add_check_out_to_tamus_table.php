<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tamus', function (Blueprint $table) {
            $table->timestamp('check_out')->nullable()->after('created_at');
        });
    }

    public function down()
    {
        Schema::table('tamus', function (Blueprint $table) {
            $table->dropColumn('check_out');
        });
    }
};