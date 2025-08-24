<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jadwal_pelajarans', function (Blueprint $table) {
            $table->id();
            $table->string('hari');
            $table->string('kelas');
            $table->foreignId('tahun_akademik_id')->constrained('tahun_akademik');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajarans');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('jadwal_pelajarans');
    }
};
