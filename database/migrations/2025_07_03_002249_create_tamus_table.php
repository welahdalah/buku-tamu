<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('tamu', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('foto')->nullable();
        $table->string('instansi');
        $table->text('alamat')->nullable();
        $table->string('no_hp')->nullable();
        $table->string('tujuan');
        $table->date('tgl_berkunjung');
        $table->text('ket')->nullable();
        $table->string('gender');
        $table->string('rating', 15)->nullable()->after('foto');
        $table->integer('rating_pelayanan')->nullable();
        $table->integer('rating_fasilitas')->nullable();
        $table->integer('rating_kebersihan')->nullable();
        $table->decimal('rating_average', 2, 1)->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tamus');
    }
};
