<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('agenda')) {
            Schema::create('agenda', function (Blueprint $table) {
                $table->id('agenda_id');
                $table->string('judul');
                $table->text('deskripsi');
                $table->datetime('tanggal_mulai');
                $table->datetime('tanggal_selesai');
                $table->string('lokasi');
                $table->foreignId('user_id')->constrained('users', 'user_id');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('agenda');
    }
};