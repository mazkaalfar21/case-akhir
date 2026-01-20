<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('artikel')) {
            Schema::create('artikel', function (Blueprint $table) {
                $table->id('artikel_id');
                $table->string('judul');
                $table->text('konten');
                $table->datetime('tanggal_posting');
                $table->enum('status', ['draft', 'published'])->default('draft');
                $table->string('lampiran')->nullable();
                $table->foreignId('user_id')->constrained('users', 'user_id');
                $table->foreignId('kategori_id')->constrained('kategori', 'kategori_id');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('artikel');
    }
};