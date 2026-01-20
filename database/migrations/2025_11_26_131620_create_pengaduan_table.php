<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('pengaduan')) {
            Schema::create('pengaduan', function (Blueprint $table) {
                $table->id('pengaduan_id');
                $table->foreignId('user_id')->constrained('users', 'user_id');
                $table->string('judul');
                $table->text('isi');
                $table->string('lampiran')->nullable();
                $table->enum('status', ['menunggu', 'diproses', 'selesai'])->default('menunggu');
                $table->datetime('tanggal_pengaduan');
                $table->datetime('tindak_lanjut')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('pengaduan');
    }
};