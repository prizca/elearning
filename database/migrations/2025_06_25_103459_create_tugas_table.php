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
       Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('kelas');
            $table->text('deskripsi');
            $table->enum('tipe', ['post_test', 'ulangan']);
            $table->string('file_path')->nullable();
            $table->string('link')->nullable();
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajarans');
            $table->foreignId('guru_id')->constrained('users');
            $table->date('tanggal_deadline');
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
        Schema::dropIfExists('tugas');
    }
};
