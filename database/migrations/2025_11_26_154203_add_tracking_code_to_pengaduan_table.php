<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pengaduan', function (Blueprint $table) {
            $table->string('kode_tracking')->unique()->nullable()->after('pengaduan_id');
            $table->text('catatan_tindak_lanjut')->nullable()->after('tindak_lanjut');
        });
    }

    public function down()
    {
        Schema::table('pengaduan', function (Blueprint $table) {
            $table->dropColumn(['kode_tracking', 'catatan_tindak_lanjut']);
        });
    }
};